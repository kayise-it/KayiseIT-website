<?php

namespace App\Services\Hr;

use App\Models\ContractClause;
use App\Models\EmployeeContract;
use App\Support\LabourLaw;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * Assembles a contract from the clause library:
 *   common body clauses + job-title body clauses (by sort_order)
 *   + the contract's own custom clauses (placed before the "general" clause)
 *   + schedules: job-title schedules first, then common schedules.
 *
 * Clause body markup (plain text, HTML is escaped):
 *   blank line         new numbered paragraph (n.1, n.2 …)
 *   "- item"           lettered sub-item under the paragraph above
 *   "| a | b |" lines  a table; the first row is the header
 *   {placeholder}      contract value, see placeholders()
 *   {clause:key}       "clause N" of the clause with that key
 *   {schedule:key}     "Schedule N" of the schedule with that key
 */
class ContractBuilder
{
    public static function placeholderHelp(): array
    {
        return [
            'company_name' => 'Company name',
            'company_registration' => 'Company registration number',
            'company_address' => 'Company address',
            'signatory_name' => 'Company signatory (CEO)',
            'employee_name' => 'Employee full name',
            'employee_id_number' => 'Employee ID number',
            'employee_address' => 'Employee address',
            'job_title' => 'Job title on this contract',
            'contract_type' => 'Contract type label',
            'effective_date' => 'Start date',
            'end_date' => 'End date (or "not applicable")',
            'probation_months' => 'Probation months',
            'monthly_salary' => 'Gross monthly salary (R)',
            'pay_day' => 'Pay day (for example the 25th day of each month)',
            'hourly_rate' => 'Hourly rate (R)',
            'hours_per_week' => 'Ordinary hours per week',
            'monthly_hours' => 'Ordinary hours per month',
            'work_hours' => 'Working hours text',
            'work_location' => 'Place of work',
            'reports_to' => 'Reports to',
            'annual_leave_days' => 'Annual leave days per cycle',
            'response_hours' => 'Hours allowed to accept (72)',
            'nmw_hourly' => 'National minimum wage per hour',
            'nmw_gazette' => 'Gazette for the national minimum wage',
            'nmw_effective' => 'Date the national minimum wage took effect',
            'earnings_threshold' => 'BCEA earnings threshold per year',
            'threshold_gazette' => 'Gazette for the earnings threshold',
            'threshold_effective' => 'Date the earnings threshold took effect',
            'annual_earnings' => 'Twelve times the gross monthly salary',
            'fixed_term_law' => 'Section 198B paragraph for this employee',
            'remuneration_floor' => 'Wage floor sentence (minimum wage or learnership allowance)',
            'pay_terms' => 'Monthly salary table, or the program fee',
            'hours_note' => 'Extra hours sentence for program-based work',
        ];
    }

    public function placeholders(EmployeeContract $contract): array
    {
        $company = config('contracts.company');
        $employee = $contract->employee;
        $law = LabourLaw::profile($contract);
        $hours = (float) $contract->hours_per_week ?: 40;
        $monthlyHours = round($hours * 52 / 12, 2);
        $salary = (float) $contract->monthly_salary;

        return [
            'company_name' => $company['legal_name'] ?? $company['name'],
            'company_registration' => $company['registration'],
            'company_address' => $company['address'],
            'signatory_name' => $company['signatory_name'],
            'employee_name' => $employee?->full_name ?? '',
            'employee_id_number' => $employee?->identityNumber() ?: '____________',
            'employee_address' => $employee?->address ?: '____________',
            'job_title' => $contract->job_title_name,
            'contract_type' => $contract->typeLabel(),
            'effective_date' => optional($contract->effective_date)->format('j F Y') ?? '',
            'end_date' => $contract->end_date ? $contract->end_date->format('j F Y') : 'not applicable',
            'probation_months' => (string) (int) $contract->probation_months,
            'monthly_salary' => 'R'.number_format($salary, 2),
            'pay_day' => \App\Models\ContractDefault::current()->payDayLabel(),
            'hourly_rate' => 'R'.number_format($monthlyHours > 0 ? $salary / $monthlyHours : 0, 2),
            'hours_per_week' => rtrim(rtrim(number_format($hours, 2), '0'), '.'),
            'monthly_hours' => rtrim(rtrim(number_format($monthlyHours, 2), '0'), '.'),
            'work_hours' => $contract->work_hours ?: 'Monday to Friday, 08:00 to 17:00, with an unpaid meal interval of one hour',
            'work_location' => $contract->work_location ?: 'the Company\'s offices in '.$company['city'],
            'reports_to' => $contract->reports_to ?: 'the CEO',
            'annual_leave_days' => (string) (int) $contract->annual_leave_days,
            'response_hours' => (string) config('contracts.response_window_hours', 72),
            'nmw_hourly' => (string) ($law['nmw_hourly'] ?? ''),
            'nmw_gazette' => (string) ($law['nmw_gazette'] ?? ''),
            'nmw_effective' => (string) ($law['nmw_effective'] ?? ''),
            'earnings_threshold' => (string) ($law['threshold_label'] ?? ''),
            'threshold_gazette' => (string) ($law['threshold_gazette'] ?? ''),
            'threshold_effective' => (string) ($law['threshold_effective'] ?? ''),
            'annual_earnings' => (string) ($law['annual_earnings_label'] ?? ''),
            'fixed_term_law' => (string) ($law['fixed_term_law'] ?? ''),
            'remuneration_floor' => (string) ($law['remuneration_floor'] ?? ''),
            'pay_terms' => (string) ($law['pay_terms'] ?? ''),
            'hours_note' => (string) ($law['hours_note'] ?? ''),
        ];
    }

    /**
     * @return array{body: Collection, schedules: Collection}
     */
    public function sections(EmployeeContract $contract): array
    {
        $type = $contract->contract_type;
        $law = LabourLaw::profile($contract);
        $clauses = ContractClause::query()
            ->active()
            ->where(function ($q) use ($contract) {
                $q->whereNull('job_title_id');
                if ($contract->job_title_id) {
                    $q->orWhere('job_title_id', $contract->job_title_id);
                }
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(fn (ContractClause $c) => $c->appliesToType($type))
            ->filter(fn (ContractClause $c) => LabourLaw::includeClause($c->key, $law))
            ->filter(fn (ContractClause $c) => ! ($c->key === 'probation' && (int) $contract->probation_months === 0))
            ->filter(fn (ContractClause $c) => ! ($c->key === 'duration' && ! $contract->end_date));

        $body = $clauses->where('section', 'body')->values()
            ->map(fn (ContractClause $c) => ['key' => $c->key, 'title' => $c->title, 'body' => $c->body, 'custom' => false]);

        $custom = collect($contract->custom_clauses ?? [])
            ->filter(fn ($c) => filled($c['title'] ?? null) && filled($c['body'] ?? null))
            ->map(fn ($c) => ['key' => null, 'title' => $c['title'], 'body' => $c['body'], 'custom' => true])
            ->values();

        if ($custom->isNotEmpty()) {
            $at = $body->search(fn ($c) => $c['key'] === 'general');
            $at = $at === false ? $body->count() : $at;
            $body = $body->slice(0, $at)->concat($custom)->concat($body->slice($at))->values();
        }

        $schedules = $clauses->where('section', 'schedule');
        $roleSchedules = $schedules->whereNotNull('job_title_id')->values();
        if ($roleSchedules->isEmpty()) {
            $roleSchedules = collect([(object) [
                'key' => 'roles',
                'title' => strtoupper($contract->job_title_name).': ROLES AND RESPONSIBILITIES',
                'body' => "The Employee performs the duties of {job_title} that the CEO assigns and records in writing, together with any other reasonable duties related to the position.\n\nThe CEO and the Employee agree written objectives for the position within the first month after the Effective Date, and review them at the monthly review.",
            ]]);
        }

        $schedules = $roleSchedules->concat($schedules->whereNull('job_title_id')->values())
            ->map(fn ($c) => ['key' => $c->key, 'title' => $c->title, 'body' => $c->body, 'custom' => false])
            ->values();

        return ['body' => $body, 'schedules' => $schedules];
    }

    public function render(EmployeeContract $contract): string
    {
        $contract->loadMissing('employee');
        ['body' => $body, 'schedules' => $schedules] = $this->sections($contract);

        $refs = [];
        foreach ($body as $i => $c) {
            if ($c['key']) {
                $refs['clause:'.$c['key']] = 'clause '.($i + 1);
            }
        }
        foreach ($schedules as $i => $c) {
            if ($c['key']) {
                $refs['schedule:'.$c['key']] = 'Schedule '.($i + 1);
            }
        }
        $vars = $this->placeholders($contract);

        $html = '';
        foreach ($body as $i => $c) {
            $n = $i + 1;
            $html .= '<section class="clause'.($c['custom'] ? ' clause-custom' : '').'">';
            $html .= '<h3>'.$n.'. '.e(mb_strtoupper($this->fill($c['title'], $vars, $refs))).'</h3>';
            $html .= $this->renderBody($c['body'], $n.'.', $vars, $refs);
            $html .= '</section>';
        }

        foreach ($schedules as $i => $c) {
            $html .= '<section class="schedule">';
            $html .= '<h2>SCHEDULE '.($i + 1).'</h2><h3 class="schedule-title">'.e(mb_strtoupper($this->fill($c['title'], $vars, $refs))).'</h3>';
            $html .= $this->renderBody($c['body'], '', $vars, $refs);
            $html .= '</section>';
        }

        $html .= $this->signatureBlock($contract);

        return $this->header($contract, $vars).$html;
    }

    protected function header(EmployeeContract $contract, array $v): string
    {
        return '<header class="contract-header">'
            .'<h1>CONTRACT OF EMPLOYMENT</h1>'
            .'<p class="subtitle">'.e(mb_strtoupper($v['contract_type'].': '.$v['job_title'])).'</p>'
            .'<p class="ref">Reference '.e($contract->reference).'</p>'
            .'<p class="between">entered into between</p>'
            .'<p class="party">'.e($v['company_name']).'</p>'
            .'<p class="party-detail">Registration number '.e($v['company_registration']).', of '.e($v['company_address'])
            .', represented by '.e($v['signatory_name']).' in the capacity of '.e(config('contracts.company.signatory_capacity')).', who is duly authorised</p>'
            .'<p class="role">("the Company")</p><p class="between">and</p>'
            .'<p class="party">'.e(mb_strtoupper($v['employee_name'])).'</p>'
            .'<p class="party-detail">Identity number '.e($v['employee_id_number']).', of '.e($v['employee_address']).'</p>'
            .'<p class="role">("the Employee")</p>'
            .'</header>';
    }

    protected function signatureBlock(EmployeeContract $c): string
    {
        $company = config('contracts.company');
        $companySig = $c->approved_at
            ? '<p class="digital">Digitally approved and issued by <strong>'.e($c->approved_by_name).'</strong> on '.e($c->approved_at->timezone(config('app.timezone'))->format('j F Y \a\t H:i')).'</p>'
            : '<p>Signature: ______________________________</p><p>Date: ______________________________</p>';

        return '<section class="signatures"><p>SIGNED by the parties on the dates below.</p>'
            .'<div class="sig"><p><strong>For '.e($company['legal_name'] ?? $company['name']).'</strong></p>'.$companySig
            .'<p>Name: '.e($company['signatory_name']).'</p><p>Capacity: '.e($company['signatory_capacity']).'</p></div>'
            .self::SIG_START.$this->employeeSignature($c).self::SIG_END
            .'</section>';
    }

    public const SIG_START = '<!--employee-signature-->';
    public const SIG_END = '<!--/employee-signature-->';

    public function employeeSignature(EmployeeContract $c): string
    {
        $sig = $c->status === EmployeeContract::STATUS_ACCEPTED && $c->responded_at
            ? $this->signatureImage($c).'<p class="digital">Digitally accepted by <strong>'.e($c->signed_name).'</strong> on '.e($c->responded_at->timezone(config('app.timezone'))->format('j F Y \\a\\t H:i')).' (IP '.e($c->signed_ip).')</p>'
            : '<p>Signature: ______________________________</p><p>Date: ______________________________</p>';

        return '<div class="sig"><p><strong>The Employee</strong></p>'.$sig
            .'<p>Name: '.e($c->employee?->full_name).'</p><p>ID number: '.e($c->employee?->identityNumber() ?: '—').'</p></div>';
    }

    protected function signatureImage(EmployeeContract $c): string
    {
        if (! $c->signature_path || ! Storage::disk('local')->exists($c->signature_path)) {
            return '';
        }
        $raw = Storage::disk('local')->get($c->signature_path);

        return '<img class="sig-drawing" alt="Signature of '.e($c->signed_name).'" src="data:image/png;base64,'.base64_encode($raw).'">';
    }

    /**
     * Swaps the employee signature into an already-issued document, leaving
     * every clause exactly as the employee saw it.
     */
    public function withEmployeeSignature(string $html, EmployeeContract $c): string
    {
        $pattern = '/'.preg_quote(self::SIG_START, '/').'.*?'.preg_quote(self::SIG_END, '/').'/s';

        return preg_replace_callback($pattern, fn () => self::SIG_START.$this->employeeSignature($c).self::SIG_END, $html, 1);
    }

    public function fill(string $text, array $vars, array $refs): string
    {
        return preg_replace_callback('/\{([a-z_]+(?::[a-z0-9_\-]+)?)\}/i', function ($m) use ($vars, $refs) {
            $k = $m[1];
            if (str_contains($k, ':')) {
                return $refs[$k] ?? $m[0];
            }

            return array_key_exists($k, $vars) ? (string) $vars[$k] : $m[0];
        }, $text);
    }

    /**
     * Escapes first, then turns the light markup into HTML.
     */
    public function renderBody(string $body, string $prefix, array $vars, array $refs): string
    {
        $text = $this->fill(str_replace("\r\n", "\n", trim($body)), $vars, $refs);
        $blocks = preg_split("/\n\s*\n/", $text) ?: [];
        $out = '';
        $p = 0;

        foreach ($blocks as $block) {
            $lines = array_values(array_filter(array_map('rtrim', explode("\n", $block)), fn ($l) => $l !== ''));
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
                if (preg_match('/^\s*[-•]\s+(.*)$/u', $line, $m)) {
                    $items[] = $m[1];
                } else {
                    $lead[] = $line;
                }
            }

            $p++;
            $num = $prefix !== '' ? $prefix.$p : $p.'.';
            $out .= '<div class="para"><span class="num">'.e($num).'</span><div class="text">';
            if ($lead) {
                $out .= '<p>'.nl2br(e(implode("\n", $lead))).'</p>';
            }
            if ($items) {
                $out .= '<ol class="alpha">';
                foreach ($items as $item) {
                    $out .= '<li>'.e($item).'</li>';
                }
                $out .= '</ol>';
            }
            $out .= '</div></div>';
        }

        return $out;
    }

    protected function table(array $lines): string
    {
        $rows = [];
        foreach ($lines as $line) {
            $cells = array_map('trim', explode('|', trim(trim($line), '|')));
            if (count(array_filter($cells, fn ($c) => ! preg_match('/^:?-{2,}:?$/', $c))) === 0) {
                continue; // markdown separator row
            }
            $rows[] = $cells;
        }
        if (! $rows) {
            return '';
        }
        $head = array_shift($rows);
        $html = '<table class="ctable"><thead><tr>';
        foreach ($head as $h) {
            $html .= '<th>'.e($h).'</th>';
        }
        $html .= '</tr></thead><tbody>';
        foreach ($rows as $r) {
            $html .= '<tr>';
            foreach ($r as $cell) {
                $html .= '<td>'.e($cell).'</td>';
            }
            $html .= '</tr>';
        }

        return $html.'</tbody></table>';
    }
}
