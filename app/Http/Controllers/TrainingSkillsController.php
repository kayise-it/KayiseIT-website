<?php

namespace App\Http\Controllers;

use App\Services\Lmis\LmisClient;
use App\Services\Lmis\LmisRequestException;
use Illuminate\Support\Collection;

class TrainingSkillsController extends Controller
{
    /**
     * Public Training & Skills page — Academy courses from LMIS (SoT).
     * Hidden (404) when LMIS has no courses to publish.
     */
    public function __invoke(LmisClient $lmis)
    {
        $courses = $this->coursesFromLmis($lmis);
        abort_if($courses->isEmpty(), 404);

        return view('training-skills', [
            'courses' => $courses,
        ]);
    }

    private function coursesFromLmis(LmisClient $lmis): Collection
    {
        if (! $lmis->isPartnerConfigured()) {
            return collect();
        }

        try {
            $rows = $lmis->listAcademyCourses();
        } catch (LmisRequestException) {
            return collect();
        }

        return collect($rows)->map(function (array $row) {
            return (object) [
                'id' => $row['id'] ?? null,
                'title' => $row['title'] ?? '',
                'description' => $row['description'] ?? '',
                'category' => $row['category'] ?? '',
                'icon_key' => $row['icon_key'] ?? 'monitor',
                'display_order' => (int) ($row['display_order'] ?? 0),
                'show_on_frontend' => true,
            ];
        });
    }
}
