<?php

namespace App\Support;

use App\Models\ContractClause;
use App\Models\Employee;
use App\Services\Hr\ContractBuilder;

/**
 * Job description and KPIs for a staff member, taken from the job title's role schedule.
 */
class RoleBrief
{
    public function __construct(protected ContractBuilder $builder) {}

    /**
     * @return array{title: ?string, description_html: ?string, kpi_html: ?string}
     */
    public function for(Employee $employee): array
    {
        $employee->loadMissing('assignedTitle');
        $title = $employee->assignedTitle?->name ?: ($employee->job_title ?: null);
        $clause = $employee->job_title_id
            ? ContractClause::query()
                ->active()
                ->where('job_title_id', $employee->job_title_id)
                ->where('section', 'schedule')
                ->where('key', 'roles')
                ->first()
            : null;

        if (! $clause) {
            return [
                'title' => $title,
                'description_html' => null,
                'kpi_html' => null,
            ];
        }

        [$description, $kpis] = $this->split((string) $clause->body);
        $vars = ['job_title' => (string) $title];
        $refs = $this->scheduleNames((int) $employee->job_title_id);

        return [
            'title' => $title,
            'description_html' => $description !== '' ? $this->html($description, $vars, $refs) : null,
            'kpi_html' => $kpis !== '' ? $this->html($kpis, $vars, $refs) : null,
        ];
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function split(string $body): array
    {
        $body = str_replace("\r\n", "\n", trim($body));
        if (preg_match('/\n(?=(?:Targets|Weekly activity targets|Monthly results targets):)/', $body, $match, PREG_OFFSET_CAPTURE)) {
            $at = $match[0][1];

            return [trim(substr($body, 0, $at)), trim(substr($body, $at))];
        }

        return [$body, ''];
    }

    /**
     * @param  array<string, string>  $vars
     * @param  array<string, string>  $refs
     */
    protected function html(string $body, array $vars, array $refs): string
    {
        $text = $this->builder->fill(str_replace("\r\n", "\n", trim($body)), $vars, $refs);
        $blocks = preg_split("/\n\s*\n/", $text) ?: [];
        $out = '';

        foreach ($blocks as $block) {
            $lines = array_values(array_filter(array_map('rtrim', explode("\n", $block)), fn ($line) => $line !== ''));
            if (! $lines) {
                continue;
            }

            if (str_starts_with(ltrim($lines[0]), '|')) {
                $out .= $this->table($lines);
                continue;
            }

            $lead = [];
            $items = [];
            foreach ($lines as $line) {
                if (preg_match('/^\s*[-•]\s+(.*)$/u', $line, $item)) {
                    $items[] = $item[1];
                } else {
                    $lead[] = $line;
                }
            }

            $singleHeading = count($lead) === 1 && str_ends_with(trim($lead[0]), ':');
            if ($singleHeading && $items) {
                $out .= '<h3 class="text-sm font-semibold text-gray-900">'.e(rtrim(trim($lead[0]), ':')).'</h3>';
                $lead = [];
            } elseif ($singleHeading && ! $items) {
                $out .= '<h3 class="text-sm font-semibold text-gray-900">'.e(rtrim(trim($lead[0]), ':')).'</h3>';
                continue;
            }

            if ($lead) {
                $out .= '<p class="text-sm text-gray-700">'.nl2br(e(implode("\n", $lead))).'</p>';
            }
            if ($items) {
                $out .= '<ul class="flex flex-col gap-2 list-disc pl-4 text-sm text-gray-700">';
                foreach ($items as $item) {
                    $out .= '<li>'.e($item).'</li>';
                }
                $out .= '</ul>';
            }
        }

        return $out;
    }

    /**
     * @param  array<int, string>  $lines
     */
    protected function table(array $lines): string
    {
        $rows = [];
        foreach ($lines as $line) {
            $cells = array_map('trim', explode('|', trim(trim($line), '|')));
            if (count(array_filter($cells, fn ($cell) => ! preg_match('/^:?-{2,}:?$/', $cell))) === 0) {
                continue;
            }
            $rows[] = $cells;
        }
        if (! $rows) {
            return '';
        }

        $head = array_shift($rows);
        $html = '<div class="overflow-x-auto"><table class="min-w-full text-sm"><thead><tr class="text-left text-xs uppercase tracking-wide text-gray-500 border-b">';
        foreach ($head as $cell) {
            $html .= '<th class="py-2 pr-4 font-medium">'.e($cell).'</th>';
        }
        $html .= '</tr></thead><tbody class="divide-y divide-gray-100">';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($head as $index => $_) {
                $html .= '<td class="py-2 pr-4 text-gray-800">'.e($row[$index] ?? '').'</td>';
            }
            $html .= '</tr>';
        }

        return $html.'</tbody></table></div>';
    }

    /**
     * @return array<string, string>
     */
    protected function scheduleNames(int $jobTitleId): array
    {
        return ContractClause::query()
            ->active()
            ->where('section', 'schedule')
            ->where(function ($query) use ($jobTitleId) {
                $query->whereNull('job_title_id')->orWhere('job_title_id', $jobTitleId);
            })
            ->get()
            ->mapWithKeys(fn (ContractClause $clause) => ['schedule:'.$clause->key => $clause->title])
            ->all();
    }
}
