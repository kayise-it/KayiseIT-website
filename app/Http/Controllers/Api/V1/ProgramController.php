<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ProgramResource;
use App\Services\Lmis\LmisProgrammeCatalog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProgramController extends Controller
{
    public function index(Request $request, LmisProgrammeCatalog $catalog)
    {
        $programs = $catalog->forStatus($request->query('status'));
        $perPage = $this->perPage($request);
        $page = max((int) $request->query('page', 1), 1);
        $total = $programs->count();
        $slice = $programs->slice(($page - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $slice,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return ProgramResource::collection($paginator);
    }

    public function show(string $id, LmisProgrammeCatalog $catalog)
    {
        $program = $catalog->findActive($id);
        abort_unless($program, 404);

        return new ProgramResource($program);
    }

    protected function perPage(Request $request): int
    {
        return min(max((int) $request->query('per_page', 15), 1), 50);
    }
}
