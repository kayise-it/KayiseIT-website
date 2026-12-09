<?php

namespace App\Services\Mcp;

use App\Models\CaseStudy;
use App\Models\Service;
use App\Services\Lmis\LmisProgrammeCatalog;
use Illuminate\Support\Carbon;

class CatalogReader
{
    public function services(?string $slug, int $page, int $perPage): array
    {
        $query = Service::query()->orderBy('name');

        if ($slug) {
            $underscore = str_replace('-', '_', $slug);
            $query->where(function ($q) use ($slug, $underscore) {
                $q->where('slug', $slug)->orWhere('slug', $underscore);
            });
        }

        $pageResult = $query->paginate($perPage, ['*'], 'page', $page);

        return [
            'as_of' => now()->toIso8601String(),
            'definition' => 'Public service catalog from the services table.',
            'data' => collect($pageResult->items())->map(fn (Service $service) => [
                'id' => $service->id,
                'name' => $service->name,
                'slug' => $service->slug,
                'public_slug' => $service->publicSlug(),
                'description' => $service->description,
                'service_type' => $service->service_type,
                'url' => url('/services/'.$service->publicSlug()),
            ])->values()->all(),
            'meta' => $this->meta($pageResult->total(), $page, $perPage),
        ];
    }

    public function programs(?string $status, int $page, int $perPage): array
    {
        $programs = app(LmisProgrammeCatalog::class)->forStatus($status);
        $total = $programs->count();
        $slice = $programs->slice(($page - 1) * $perPage, $perPage)->values();

        return [
            'as_of' => now()->toIso8601String(),
            'definition' => 'Active programmes from LMIS. Empty when the partner API is not configured.',
            'data' => $slice->map(fn ($program) => [
                'id' => $program->id,
                'name' => $program->name,
                'program_type' => $program->program_type,
                'description' => $program->description,
                'duration' => $program->duration,
                'allows_enquiry' => $program->allows_enquiry,
                'recruitment_start_date' => optional($program->recruitment_start_date)->toDateString(),
                'recruitment_end_date' => optional($program->recruitment_end_date)->toDateString(),
                'number_needed' => $program->number_needed,
            ])->all(),
            'meta' => $this->meta($total, $page, $perPage),
        ];
    }

    public function caseStudies(?string $slug, int $page, int $perPage): array
    {
        $query = CaseStudy::query()->published()->ordered();
        if ($slug) {
            $query->where('slug', $slug);
        }

        $pageResult = $query->paginate($perPage, ['*'], 'page', $page);

        return [
            'as_of' => now()->toIso8601String(),
            'definition' => 'Published case studies.',
            'data' => collect($pageResult->items())->map(function (CaseStudy $study) use ($slug) {
                $row = [
                    'slug' => $study->slug,
                    'title' => $study->title,
                    'client_name' => $study->client_name,
                    'year' => $study->year,
                    'url' => url('/case-studies/'.$study->slug),
                ];
                if ($slug) {
                    $row['problem'] = $study->problem;
                    $row['solution'] = $study->solution;
                    $row['results'] = $study->results;
                }

                return $row;
            })->values()->all(),
            'meta' => $this->meta($pageResult->total(), $page, $perPage),
        ];
    }

    /**
     * @return array{total: int, page: int, per_page: int}
     */
    private function meta(int $total, int $page, int $perPage): array
    {
        return [
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'as_of_note' => 'Figures are from this application database at '.Carbon::now()->toIso8601String().'.',
        ];
    }
}
