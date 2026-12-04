<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RequiresStaffPermission;
use App\MediaDownsizer\ImageDownsizeException;
use App\MediaDownsizer\ImageDownsizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class DownsizerController extends Controller
{
    use RequiresStaffPermission;

    public function __construct(private readonly ImageDownsizer $downsizer)
    {
        $this->requireStaffPermission(['content.downsizer']);
    }

    public function index(Request $request)
    {
        $this->pruneOldJobs();

        return view('admin.dashboard.downsizer.index', [
            'defaults' => [
                'max_width' => (int) config('image_downsizer.max_width', 1600),
                'quality' => (int) config('image_downsizer.quality', 82),
                'format' => 'webp',
            ],
            'webpSupported' => $this->downsizer->supportsWebp(),
            'limits' => [
                'files' => (int) config('image_downsizer.tool.max_files', 200),
                'batch' => (int) config('image_downsizer.tool.batch_size', 10),
                'file_kb' => (int) config('image_downsizer.tool.max_file_kb', 30720),
            ],
            'jobs' => $this->recentJobs($request),
        ]);
    }

    public function process(Request $request): JsonResponse
    {
        $batchMax = (int) config('image_downsizer.tool.batch_size', 10) * 2;
        $maxKb = (int) config('image_downsizer.tool.max_file_kb', 30720);

        $request->validate([
            'job' => ['nullable', 'uuid'],
            'images' => ['required', 'array', 'min:1', 'max:'.$batchMax],
            'max_width' => ['nullable', 'integer', 'min:100', 'max:8000'],
            'quality' => ['nullable', 'integer', 'min:30', 'max:100'],
            'format' => ['nullable', 'in:webp,jpg,png,keep'],
        ]);

        $options = [
            'max_width' => $request->integer('max_width') ?: null,
            'quality' => $request->integer('quality') ?: null,
            'format' => $request->input('format', 'webp'),
        ];

        // The browser sends files in small batches that share one job id.
        $jobId = (string) ($request->input('job') ?: Str::uuid());
        $jobDir = $this->jobDirectory($request, $jobId);
        File::ensureDirectoryExists($jobDir);

        $results = [];
        foreach ((array) $request->file('images') as $file) {
            $name = $file ? $file->getClientOriginalName() : 'image';

            if (! $file || ! $file->isValid()) {
                $results[] = $this->failure($name, 'The upload did not finish.');

                continue;
            }

            if ($file->getSize() > $maxKb * 1024) {
                $results[] = $this->failure($name, 'File is larger than '.round($maxKb / 1024).' MB.');

                continue;
            }

            try {
                $result = $this->downsizer->processUpload($file, $jobDir, $options);
            } catch (ImageDownsizeException $e) {
                $results[] = $this->failure($name, $e->getMessage());

                continue;
            }

            $results[] = [
                'source' => $name,
                'error' => null,
                'download_url' => route('dashboard.downsizer.file', ['job' => $jobId, 'name' => $result->filename]),
            ] + $result->toArray();
        }

        $ok = array_values(array_filter($results, fn ($r) => $r['error'] === null));
        $manifestPath = $jobDir.'/.job.json';
        $previous = is_file($manifestPath) ? json_decode((string) file_get_contents($manifestPath), true) : null;
        $previous = is_array($previous) ? $previous : [];

        if ($ok === [] && $previous === []) {
            File::deleteDirectory($jobDir);

            return response()->json(['job' => null, 'results' => $results]);
        }

        $summary = [
            'id' => $jobId,
            'created_at' => $previous['created_at'] ?? now()->toIso8601String(),
            'files' => (int) ($previous['files'] ?? 0) + count($ok),
            'bytes_before' => (int) ($previous['bytes_before'] ?? 0) + (int) array_sum(array_column($ok, 'original_bytes')),
            'bytes_after' => (int) ($previous['bytes_after'] ?? 0) + (int) array_sum(array_column($ok, 'new_bytes')),
        ];

        File::put($manifestPath, json_encode($summary, JSON_UNESCAPED_SLASHES));

        return response()->json([
            'job' => $summary + [
                'zip_url' => route('dashboard.downsizer.zip', ['job' => $jobId]),
                'delete_url' => route('dashboard.downsizer.destroy', ['job' => $jobId]),
            ],
            'results' => $results,
        ]);
    }

    public function file(Request $request, string $job, string $name): BinaryFileResponse
    {
        $path = $this->jobDirectory($request, $job).'/'.basename($name);
        abort_if(str_starts_with(basename($name), '.') || ! is_file($path), 404);

        return response()->download($path, basename($name));
    }

    public function zip(Request $request, string $job): BinaryFileResponse
    {
        $dir = $this->jobDirectory($request, $job);
        abort_unless(is_dir($dir), 404);

        $files = array_values(array_filter(
            File::files($dir),
            fn ($file) => ! str_starts_with($file->getFilename(), '.')
        ));
        abort_if($files === [], 404);

        $zipPath = tempnam(sys_get_temp_dir(), 'dszip_');
        $zip = new ZipArchive();
        abort_unless($zip->open($zipPath, ZipArchive::OVERWRITE) === true, 500);
        foreach ($files as $file) {
            $zip->addFile($file->getPathname(), $file->getFilename());
        }
        $zip->close();

        return response()
            ->download($zipPath, 'kayise-images-'.now()->format('Ymd-His').'.zip')
            ->deleteFileAfterSend(true);
    }

    public function destroy(Request $request, string $job)
    {
        $dir = $this->jobDirectory($request, $job);
        if (is_dir($dir)) {
            File::deleteDirectory($dir);
        }

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->route('dashboard.downsizer')->with('success', 'Job removed.');
    }

    /** @return array<string, mixed> */
    private function failure(string $name, string $message): array
    {
        return [
            'source' => $name,
            'filename' => null,
            'error' => $message,
            'download_url' => null,
        ];
    }

    private function baseDirectory(Request $request): string
    {
        return storage_path('app/'.trim((string) config('image_downsizer.tool.disk_path', 'downsizer'), '/').'/'.(int) $request->user()->id);
    }

    private function jobDirectory(Request $request, string $job): string
    {
        abort_unless(Str::isUuid($job), 404);

        return $this->baseDirectory($request).'/'.$job;
    }

    /** @return list<array<string, mixed>> */
    private function recentJobs(Request $request): array
    {
        $base = $this->baseDirectory($request);
        if (! is_dir($base)) {
            return [];
        }

        $jobs = [];
        foreach (File::directories($base) as $dir) {
            $id = basename($dir);
            $manifest = $dir.'/.job.json';
            if (! Str::isUuid($id) || ! is_file($manifest)) {
                continue;
            }
            $data = json_decode((string) file_get_contents($manifest), true);
            if (! is_array($data)) {
                continue;
            }
            $jobs[] = $data + [
                'zip_url' => route('dashboard.downsizer.zip', ['job' => $id]),
                'delete_url' => route('dashboard.downsizer.destroy', ['job' => $id]),
            ];
        }

        usort($jobs, fn ($a, $b) => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));

        return array_slice($jobs, 0, 10);
    }

    private function pruneOldJobs(): void
    {
        $root = storage_path('app/'.trim((string) config('image_downsizer.tool.disk_path', 'downsizer'), '/'));
        if (! is_dir($root)) {
            return;
        }

        $cutoff = now()->subDays((int) config('image_downsizer.tool.keep_days', 7))->getTimestamp();
        foreach (File::directories($root) as $userDir) {
            foreach (File::directories($userDir) as $jobDir) {
                if (filemtime($jobDir) < $cutoff) {
                    File::deleteDirectory($jobDir);
                }
            }
        }
    }
}
