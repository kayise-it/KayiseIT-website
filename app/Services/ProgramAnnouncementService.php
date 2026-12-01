<?php

namespace App\Services;

use App\Models\Announcement;
use App\Services\Lmis\LmisProgramme;

/**
 * Announcement helpers for programmes. Local internship_programs is gone —
 * create/update no longer persist a programme↔announcement FK on Website.
 */
class ProgramAnnouncementService
{
    public function defaultFields(LmisProgramme $program): array
    {
        return [
            'title' => 'New programme: '.$program->name,
            'description' => $program->description,
            'link' => route('programs'),
            'badge' => 'OPPORTUNITY',
            'expires_at' => $program->recruitment_end_date
                ? $program->recruitment_end_date->endOfDay()->format('Y-m-d\TH:i')
                : null,
        ];
    }

    public function createForProgram(LmisProgramme $program, array $data): Announcement
    {
        $announcement = new Announcement();
        $announcement->title = $data['title'];
        $announcement->message = $data['description'];
        $announcement->description = $data['description'];
        $announcement->link = $data['link'] ?? route('programs');
        $announcement->badge = $data['badge'] ?? 'OPPORTUNITY';
        $announcement->is_active = true;
        $announcement->expires_at = ! empty($data['expires_at'])
            ? $data['expires_at']
            : now()->addDays(7);
        $announcement->save();

        return $announcement;
    }

    public function updateForProgram(LmisProgramme $program, array $data): ?Announcement
    {
        return $this->createForProgram($program, $data);
    }

    public function unpublishForProgram(LmisProgramme $program): void
    {
        // No local programme announcement FK after LMIS SoT move.
    }
}






