<?php

namespace Database\Seeders;

use App\Models\ContractClause;
use App\Models\JobTitle;
use Illuminate\Database\Seeder;

/**
 * Clause library built from the KAYISE IT Business Developer contract (Dec 2026).
 * Common clauses apply to every contract; role clauses are keyed to a job title slug.
 * Re-running updates clauses by (key, job title) and leaves admin-added clauses alone.
 */
class ContractClauseSeeder extends Seeder
{
    protected const FIXED = ['fixed_term', 'part_time', 'internship'];

    public function run(): void
    {
        foreach ($this->common() as $c) {
            $this->put(null, $c);
        }

        foreach ($this->roles() as $slug => $clauses) {
            $title = JobTitle::where('slug', $slug)->first();
            if (! $title) {
                continue;
            }
            foreach ($clauses as $c) {
                $this->put($title->id, $c);
            }
        }
    }

    protected function put(?int $titleId, array $c): void
    {
        ContractClause::updateOrCreate(
            ['key' => $c['key'], 'job_title_id' => $titleId, 'section' => $c['section'] ?? 'body'],
            [
                'title' => $c['title'],
                'body' => trim($c['body']),
                'contract_types' => $c['types'] ?? null,
                'sort_order' => $c['sort'],
                'is_active' => true,
            ]
        );
    }

    protected function common(): array
    {
        return [
            ['key' => 'interpretation', 'sort' => 10, 'title' => 'Interpretation', 'body' => <<<'TXT'
In this Agreement, unless the context indicates otherwise:
- "Agreement" means this contract of employment and its Schedules;
- "BCEA" means the Basic Conditions of Employment Act 75 of 1997;
- "CCMA" means the Commission for Conciliation, Mediation and Arbitration;
- "CEO" means the Chief Executive Officer of the Company, or any person the CEO appoints in writing to act on the CEO's behalf;
- "Effective Date" means {effective_date};
- "End Date" means {end_date};
- "Financial Year" means the Company's financial year, which runs from 1 March to the last day of February;
- "KIT System" means the Company's customer, project and management systems, including KAYISE OS, or any replacement system the Company designates in writing;
- "LRA" means the Labour Relations Act 66 of 1995;
- "POPIA" means the Protection of Personal Information Act 4 of 2013.

Headings are for convenience only. The Schedules form part of this Agreement. Where a clause and a Schedule conflict, the clause prevails.
TXT],
            ['key' => 'appointment', 'sort' => 20, 'title' => 'Appointment', 'body' => <<<'TXT'
The Company employs the Employee as {job_title}, and the Employee accepts the appointment on the terms of this Agreement.

With effect from the Effective Date, this Agreement replaces all earlier terms of employment between the parties. Where the Employee was already employed by the Company, continuous service runs from the start of that earlier employment and counts for purposes of leave, notice and severance pay, and leave balances carry over into this Agreement.
TXT],
            ['key' => 'duration', 'sort' => 30, 'types' => self::FIXED, 'title' => 'Duration and renewal', 'body' => <<<'TXT'
This Agreement commences on the Effective Date and terminates automatically on the End Date, without any notice being required.

At least one month before the End Date, the Company will inform the Employee in writing whether it offers a renewal or a new contract. In making that decision, the Company will consider the Employee's performance against {schedule:roles}, the continued operational need for the position and the Company's financial position.

A renewal or new contract is valid only if it is recorded in writing and accepted by both parties before the End Date.

The Employee acknowledges that no promise or representation has been made, and that there is no expectation, that this Agreement will be renewed or converted into permanent employment. No performance result, payment earned or verbal statement creates such an expectation.
TXT],
            ['key' => 'fixed_term_reason', 'sort' => 40, 'types' => self::FIXED, 'title' => 'Reason for the fixed term', 'body' => <<<'TXT'
At the date of signature, the Company employs fewer than 10 employees. Section 198B of the LRA therefore does not apply to this Agreement.

The parties further record that the Company is building its revenue base and requires a defined period to assess the position against actual results before making a longer commitment.
TXT],
            ['key' => 'probation', 'sort' => 50, 'title' => 'Probation', 'body' => <<<'TXT'
The first {probation_months} months from the Effective Date are a probationary period.

During probation, the Company will explain the required standards, provide reasonable guidance and training, and review the Employee's progress at least monthly.

If the Employee does not meet the required standards, the Company may extend probation once, by a period of not more than one month, or terminate the employment after following the procedure in {schedule:performance} and the Code of Good Practice: Dismissal.
TXT],
            ['key' => 'duties', 'sort' => 60, 'title' => 'Duties', 'body' => <<<'TXT'
The Employee reports to {reports_to}.

The Employee shall perform the roles and responsibilities set out in {schedule:roles} and any other reasonable duties related to the position that the Company assigns.

The Employee shall serve the Company faithfully and diligently, devote full working time and attention to the Company's business during working hours, and comply with all lawful and reasonable instructions and policies of the Company.
TXT],
            ['key' => 'reporting', 'sort' => 70, 'title' => 'Reporting', 'body' => <<<'TXT'
The Employee shall submit a short weekly report to {reports_to} by 15:00 every Friday, covering work completed, work planned for the following week and any obstacles.

All figures in a report must be drawn from the KIT System. Any difference between a report and the KIT System must be explained in the report.

Timely and accurate reporting is a condition of this Agreement. A late, incomplete or inaccurate report is dealt with under {schedule:discipline}. A falsified report constitutes serious misconduct.
TXT],
            ['key' => 'authority', 'sort' => 80, 'title' => 'Limits of authority', 'body' => <<<'TXT'
Only the CEO may bind the Company. The Employee may not, without the CEO's prior written approval:
- sign any agreement, order, letter of intent, tender document or other document on behalf of the Company;
- quote any price other than an approved Company price, or grant any discount not permitted in writing;
- agree payment terms, delivery dates, scope of work or guarantees with any customer;
- request or allow any customer to pay into any account other than the Company's business bank account, or accept cash on behalf of the Company;
- commit the Company to any expense exceeding R500; or
- speak to the media on behalf of the Company, or publish information about customers or transactions on social media.

Any commitment the Employee makes in breach of this clause does not bind the Company, and the breach is misconduct under {schedule:discipline}.
TXT],
            ['key' => 'hours', 'sort' => 90, 'title' => 'Place and hours of work', 'body' => <<<'TXT'
The Employee works at {work_location}, at customer premises and at any other place the duties reasonably require.

The Employee's ordinary hours of work are {work_hours}, totalling {hours_per_week} hours a week.

The Employee is not required to respond to customer calls or messages outside ordinary hours unless the Company requests this in writing. Work performed at the Company's request outside ordinary hours is treated as overtime.

The Employee may be asked to attend occasional evening or weekend events. Attendance is by agreement, and the time is remunerated or compensated with time off in accordance with the BCEA.
TXT],
            ['key' => 'overtime', 'sort' => 100, 'title' => 'Overtime', 'body' => <<<'TXT'
Overtime means work in excess of 45 hours in a week, or in excess of the Employee's ordinary daily hours by agreement. Overtime is voluntary, must be authorised in writing in advance and may not exceed 10 hours in any week.

Overtime is paid at one and a half times the Employee's hourly rate or, by written agreement, compensated with paid time off. Work on a Sunday or public holiday is remunerated as required by the BCEA.

The Employee's hourly rate is the monthly basic salary divided by the ordinary hours per month, being {monthly_hours} hours.
TXT],
            ['key' => 'remuneration', 'sort' => 110, 'title' => 'Remuneration', 'body' => <<<'TXT'
The Company shall pay the Employee a gross monthly basic salary as follows:

| Period | Gross basic salary per month | Hourly rate |
| {effective_date} to {end_date} ({hours_per_week} hours a week) | {monthly_salary} | {hourly_rate} |

The salary is paid by electronic transfer into the Employee's nominated bank account on or before the 25th day of each month or, if that day is not a working day, on the preceding working day.

The basic salary is guaranteed. It will never be less than the National Minimum Wage. If the National Minimum Wage increases above the hourly rate, the Company will increase the salary accordingly from the date of that increase.

Any further increase is at the Company's discretion and takes effect only when confirmed in writing.
TXT],
            ['key' => 'bonuses', 'sort' => 120, 'title' => 'Bonuses', 'body' => <<<'TXT'
The Company may, in its discretion, pay a once-off bonus for the Employee's contribution to a grant, tender, partnership or project. Any such bonus is agreed in writing for that matter only and creates no entitlement to any future bonus.
TXT],
            ['key' => 'deductions', 'sort' => 130, 'title' => 'Deductions', 'body' => <<<'TXT'
The Company shall deduct employees' tax (PAYE), the Employee's contribution to the Unemployment Insurance Fund (UIF) and any other amount required by law.

The Company shall make no other deduction unless the Employee has agreed to it in writing, as required by section 34 of the BCEA.

The Employee hereby agrees that the Company may deduct:
- the value of any loss of or damage to Company property, or any Company money not accounted for, caused by the Employee's fault, but only after the Company has informed the Employee of the facts in writing and given a fair opportunity to respond; and
- any advance or loan the Employee has requested in writing.

These deductions may not exceed 25% of the Employee's net remuneration in any month.
TXT],
            ['key' => 'expenses', 'sort' => 140, 'title' => 'Travel, equipment and expenses', 'body' => <<<'TXT'
Any laptop, telephone, data allowance or other tool the Company provides is recorded in writing, remains Company property and is used for Company business.

Business travel in the Employee's own vehicle must be approved before the trip and is reimbursed at the rate per kilometre prescribed by the South African Revenue Service, against a logbook submitted by the 5th day of the following month. Travel claims are limited to R1,500 per month unless the CEO approves a higher amount in writing before the trip.

When using their own vehicle, the Employee must hold a valid driver's licence and keep the vehicle roadworthy and insured. The Company is not liable for damage to the Employee's vehicle or for traffic fines.

Other business expenses are reimbursed only if approved in advance and claimed within 30 days with a valid tax invoice or receipt.
TXT],
            ['key' => 'leave', 'sort' => 150, 'title' => 'Leave and public holidays', 'body' => <<<'TXT'
Annual leave: the Employee is entitled to {annual_leave_days} working days of paid annual leave in each 12-month leave cycle, accruing monthly. Leave is taken at times agreed in advance and is recorded in the Company's leave register. The Company may require the Employee to take up to five days of annual leave during its December closing period. Accrued annual leave not taken is paid out on termination of employment.

Sick leave: the Employee is entitled to 30 days of paid sick leave in each 36-month cycle. During the first six months of service, the Employee is entitled to one day of paid sick leave for every 26 days worked.

The Employee must notify {reports_to} before 08:30 on each day of absence. A medical certificate is required for an absence of more than two consecutive days, or for any absence on more than two occasions in an eight-week period.

Family responsibility leave: once the Employee has more than four months' service, the Employee is entitled to three days of paid family responsibility leave in each annual cycle for the circumstances listed in section 27 of the BCEA. The Company may request reasonable proof.

Maternity, parental and adoption leave: the Employee is entitled to these forms of leave as provided in the BCEA, as interpreted by the courts. This leave is unpaid by the Company, and the Employee may claim benefits from the UIF.

Public holidays: the Employee is paid for every public holiday that falls on a normal working day. Work on a public holiday is by agreement only and is paid at double the Employee's daily rate.

Unpaid leave may be granted at the Company's discretion and in writing. Every approved leave period is confirmed to the Employee with a written leave clearance.
TXT],
            ['key' => 'systems', 'sort' => 160, 'title' => 'Company systems and monitoring', 'body' => <<<'TXT'
The Employee shall use the Company's systems for all work, and in particular shall:
- record work, contacts, meetings and outcomes in the KIT System by the end of each working day;
- use the KAYISE IT email address for all written communication with customers and partners; and
- use Trello for tasks and Google Drive for documents, as the Company directs.

The Employee shall not keep customer information only on a personal device or personal account. Where the Employee communicates with a customer on WhatsApp, the substance of the communication is recorded in the KIT System on the same day.

The Company's email, systems, devices and accounts, including KAYISE OS, are provided for business purposes. The Employee consents to the Company monitoring, accessing and keeping records of them for legitimate business purposes, including performance measurement, security and the investigation of misconduct. The Company does not monitor the Employee's private communications on personal devices.

No decision about the Employee's remuneration, discipline or employment is made on the basis of monitoring data alone. A person reviews the facts, and the Employee is given an opportunity to respond, before any such decision is made.
TXT],
            ['key' => 'confidentiality', 'sort' => 170, 'title' => 'Confidentiality', 'body' => <<<'TXT'
Customer lists, leads, pricing, margins, proposals, tender documents, grant applications, financial information, supplier terms, software, source code, course material and staff information are confidential and are the property of the Company.

The Employee shall use confidential information only for the Company's business and shall not copy, send or disclose it to any person outside the Company, during or after employment, except where the law requires disclosure.
TXT],
            ['key' => 'ip', 'sort' => 180, 'title' => 'Intellectual property', 'body' => <<<'TXT'
All work the Employee creates in the course of employment, including software, designs, proposals, presentations, templates, marketing content, course material, customer lists and databases, belongs to the Company. The Employee hereby assigns to the Company all copyright and other intellectual property rights in that work and shall not use it after the employment ends.
TXT],
            ['key' => 'conflicts', 'sort' => 190, 'title' => 'Outside interests and conflicts of interest', 'body' => <<<'TXT'
The Employee shall disclose in writing to the CEO, before taking it on, any other paid work or business interest.

While employed, the Employee shall not work for, advise or hold an interest in any business that offers training, IT, software or digital services in competition with the Company, and shall not sell any product or service of their own to a customer or prospect of the Company.

The Employee shall declare in writing any gift or hospitality worth more than R500 offered by a customer, supplier or partner.
TXT],
            ['key' => 'anti_bribery', 'sort' => 200, 'title' => 'Anti-bribery and public-sector dealings', 'body' => <<<'TXT'
The Employee shall not offer, give, request or accept any payment, gift or favour to obtain or retain business, in particular from or to an official of any government department, municipality, SETA, public college or state-owned entity, and shall comply with the Prevention and Combating of Corrupt Activities Act 12 of 2004.

The Employee shall not contact any evaluation or adjudication official about a tender that is open or under evaluation, and shall report any request for a bribe to the CEO immediately.
TXT],
            ['key' => 'non_solicitation', 'sort' => 210, 'title' => 'Non-solicitation', 'body' => <<<'TXT'
For a period of six months after the employment ends, for whatever reason, the Employee shall not, directly or indirectly, solicit or accept business for training, IT, software or digital services that compete with the Company's, from any customer or prospect with whom the Employee dealt during the last 12 months of employment.

For the same period, the Employee shall not induce or encourage any employee or contractor of the Company to leave the Company.

The parties agree that these restrictions are reasonable and necessary to protect the Company's customer connections, and that they do not prevent the Employee from working in the Employee's field generally.
TXT],
            ['key' => 'property', 'sort' => 220, 'title' => 'Company property', 'body' => <<<'TXT'
Devices, documents, price lists, samples, access cards and passwords remain the property of the Company. The Employee shall return them on request and on the last day of employment in good condition, fair wear and tear excepted.
TXT],
            ['key' => 'popia', 'sort' => 230, 'title' => 'Personal information', 'body' => <<<'TXT'
The Company processes the Employee's personal information for purposes of employment, payroll, tax, UIF, the monitoring described in {clause:systems} and legal compliance, as permitted by POPIA.

The Employee shall protect the personal information of customers, learners and staff in accordance with POPIA and shall report any loss or unauthorised disclosure of such information to the CEO immediately.
TXT],
            ['key' => 'performance', 'sort' => 240, 'title' => 'Performance management and discipline', 'body' => <<<'TXT'
The Company manages the Employee's performance in accordance with {schedule:performance} and conduct in accordance with the disciplinary code and procedure in {schedule:discipline}.

A failure to meet targets does not terminate this Agreement automatically. Any termination for poor performance follows the procedure in {schedule:performance}.
TXT],
            ['key' => 'termination', 'sort' => 250, 'title' => 'Termination of employment', 'body' => <<<'TXT'
The employment may end in any of the following ways:

| Route | Initiated by | Notice | Procedure | Payable to the Employee |
| Expiry of a fixed term | Automatic | None | Duration clause | Final pay |
| Mutual separation | Either party, by agreement | As agreed | {clause:separation} and {schedule:separation} | Final pay and any agreed separation payment |
| Resignation | Employee | Notice below | Written resignation | Final pay |
| Poor performance, including at the end of probation | Company | Notice below | {schedule:performance} | Final pay |
| Misconduct | Company | Notice below, or none for serious misconduct | {schedule:discipline} | Final pay |
| Operational requirements | Company | Notice below | Section 189 of the LRA | Final pay and severance pay |
| Incapacity (ill health or injury) | Company | Notice below | Investigation and consultation | Final pay |

Notice: either party shall give written notice of termination of not less than one week during the first six months of service, two weeks after six months and up to one year of service, and four weeks after one year of service, calculated from the start of the Employee's continuous service. Notice may not be given during, or run concurrently with, annual leave.

Before any End Date, the Company may terminate the employment only for a fair reason relating to the Employee's conduct, capacity or the Company's operational requirements, and only after following a fair procedure.

The Company may pay the Employee in lieu of notice. It may also require the Employee, after handing over the work, to remain away from work and from customers for all or part of the notice period on full pay.

The Employee resigns by letter or email addressed to the CEO. If the Company releases the Employee before the notice period ends, it pays the remainder of the notice period.

The Company may dismiss the Employee without notice for serious misconduct, but only after a disciplinary hearing in accordance with {schedule:discipline}.

If the Company's financial position or operational needs mean that it can no longer sustain the position, it may terminate the employment after consulting the Employee in accordance with section 189 of the LRA. The Company will first consider alternatives, such as other duties, reduced hours or unpaid leave. If the employment ends, the Company will pay severance pay of not less than one week's remuneration for each completed year of continuous service, as required by section 41 of the BCEA.

If illness or injury prevents the Employee from working for an extended period, the Company will investigate, consider adjustments or alternative work and consult the Employee before making any decision.
TXT],
            ['key' => 'separation', 'sort' => 260, 'title' => 'Mutual separation', 'body' => <<<'TXT'
Either party may request a meeting to discuss ending the employment by agreement. Such a request is made in good faith and without prejudice. It is neither a dismissal nor a resignation, and either party may decline it without any consequence.

The Company shall not pressure the Employee, or threaten dismissal, to obtain the Employee's agreement.

A separation is valid only if it is recorded in an agreement substantially in the form of {schedule:separation}, which the Employee signs after having had at least three working days to consider it and the opportunity to obtain advice.

Either party may, with the other's consent, apply to the CCMA to have a signed separation agreement made an arbitration award in terms of section 142A of the LRA.
TXT],
            ['key' => 'exit', 'sort' => 270, 'title' => 'Exit and handover', 'body' => <<<'TXT'
Whatever the reason for the termination, the Employee shall complete the handover set out in {schedule:handover} before the last working day, including a written status report on all open work.

On the last working day, the Company will close the Employee's access to its systems and email. The Employee shall return all Company property, delete all Company and customer information from personal devices and accounts, and confirm this in writing.

The parties shall agree on how the Employee's departure is communicated to customers and staff. Neither party shall make any untrue or damaging statement about the other.
TXT],
            ['key' => 'final_pay', 'sort' => 280, 'title' => 'Final payment and documents', 'body' => <<<'TXT'
On termination, and in any event within seven days after the Employee's last working day, the Company shall pay:
- the basic salary up to the last working day;
- remuneration for accrued annual leave not taken;
- notice pay, where the Company pays in lieu of notice;
- any commission or bonus due in terms of this Agreement; and
- severance pay, and any separation payment agreed under {schedule:separation}, where applicable.

The Company may set off against these amounts only the deductions permitted by {clause:deductions}.

The Company shall issue a certificate of service, the UIF declaration (UI-19) recording the true reason for termination, and an employee tax certificate (IRP5).
TXT],
            ['key' => 'general', 'sort' => 900, 'title' => 'General', 'body' => <<<'TXT'
This Agreement is the entire agreement between the parties regarding the Employee's employment. No variation or cancellation is valid unless recorded in writing and accepted by both parties.

If any provision of this Agreement is found to be invalid or unenforceable, that provision is severed and the remaining provisions remain in force.

No indulgence or failure to enforce any right on any occasion constitutes a waiver of that right.

The parties choose the addresses on page 1 of this Agreement, and their email addresses, for the delivery of notices and legal documents. Notices must be in writing.

The parties agree that this Agreement may be concluded electronically. The Employee's acceptance through the Company's contract system, by typing their full name and confirming their identity, is a valid signature for purposes of the Electronic Communications and Transactions Act 25 of 2002, and the Company keeps an audit record of the acceptance.

This Agreement is governed by the laws of the Republic of South Africa. At the date of signature, no bargaining council agreement or sectoral determination applies to the Company's business. Disputes are referred to the CCMA or the Labour Court, as the case may be.
TXT],
            ['key' => 'acknowledgement', 'sort' => 910, 'title' => 'Acknowledgement by the Employee', 'body' => <<<'TXT'
The Employee confirms that:
- this Agreement was made available with the opportunity to obtain advice before acceptance;
- its terms, including the duration, the roles and responsibilities, the targets, the reporting requirements and the ways in which the employment may end, were explained and are understood;
- the Employee agrees to the deductions in {clause:deductions} and consents to the monitoring in {clause:systems}; and
- the Employee has received a copy of this Agreement.

If the Employee does not accept this Agreement within {response_hours} hours of it being issued, the offer lapses and the Company records that the Employee is not interested in it.
TXT],

            // ── Common schedules ──
            ['key' => 'performance', 'section' => 'schedule', 'sort' => 500, 'title' => 'Performance management procedure', 'body' => <<<'TXT'
Monthly review: in the first week of each month, {reports_to} and the Employee hold a review meeting at which they discuss the Employee's reports, compare results with {schedule:roles}, and record what is going well, what must improve and the agreed actions. Both confirm the record, and the Employee receives a copy.

Probation review: at the end of probation, the Company confirms one of the following outcomes in writing:
- confirmation, where the required standards were met;
- extension of probation by not more than one month, where the standards were nearly met, stating the shortcomings and the support to be provided; or
- termination, where the standards were clearly not met despite guidance and training, after a meeting at which the Employee may respond and may be assisted by a fellow employee.

Counselling: where results fall below the minimum in {schedule:roles} for three consecutive months, or activity falls below the minimum for three consecutive weeks, {reports_to} discusses the reasons with the Employee, agrees on support such as coaching or joint work, and records the discussion.

Performance improvement plan: if the next monthly review still shows a shortfall, the Company issues a written performance improvement plan of 30 days, which states the specific targets, the support the Company will provide and the dates of weekly progress meetings, and warns that failure to improve may lead to dismissal.

Final performance meeting: if the targets in the plan are met, normal monthly reviews resume. If they are not met, the Company gives at least 48 hours' written notice of a meeting setting out the shortfall and the supporting evidence. At the meeting, the Employee may respond and may be assisted by a fellow employee. The Company considers alternatives, such as an extended plan or other duties, before reaching a decision.

Dismissal for poor performance: if the Company decides to dismiss, it gives the decision and reasons in writing, gives notice or pays in lieu of notice, pays all final amounts and informs the Employee of the right to refer a dispute to the CCMA within 30 days.

At any stage, either party may propose a mutual separation under {clause:separation}.
TXT],
            ['key' => 'discipline', 'section' => 'schedule', 'sort' => 510, 'title' => 'Disciplinary code and procedure', 'body' => <<<'TXT'
The sanction depends on the seriousness of the offence and whether it is repeated. The following list is a guide and not a closed list, and the circumstances of each case are considered.

| Offence | First offence | Second offence | Third offence |
| Late arrival, failure to update the KIT System, or a late or incomplete report | Verbal warning | Written warning | Final written warning |
| Absence without notifying the Company | Written warning | Final written warning | Dismissal |
| Failure to follow a lawful and reasonable instruction | Written warning | Final written warning | Dismissal |
| Keeping customer information only on personal devices or accounts | Written warning | Final written warning | Dismissal |
| Unauthorised price, discount, payment term or commitment | Final written warning | Dismissal | |
| Undisclosed competing work or conflict of interest | Final written warning | Dismissal | |
| Rude or abusive conduct towards customers or colleagues | Final written warning | Dismissal | |
| Working under the influence of alcohol or drugs | Final written warning or dismissal | Dismissal | |
| Requesting payment into a non-Company account, or accepting cash | Dismissal | | |
| Falsifying records, reports, timesheets, logbooks or claims | Dismissal | | |
| Offering or accepting a bribe, or contacting a tender official | Dismissal | | |
| Theft, fraud or dishonesty | Dismissal | | |
| Diverting customers or work to a competitor or to oneself | Dismissal | | |
| Serious breach of confidentiality or POPIA | Dismissal | | |
| Assault, threats or harassment | Dismissal | | |

Validity of warnings: a verbal warning remains valid for three months, a written warning for six months and a final written warning for 12 months.

Procedure: the Company investigates and gathers the facts before deciding whether a hearing is required. The Employee receives written notice of the allegations at least 48 hours before the hearing.

At the hearing, the Employee may respond, present evidence and be assisted by a fellow employee. Where possible, the chairperson is not the person who reported the offence, and the Company may appoint an external chairperson.

The chairperson decides whether the Employee is guilty and, if so, the appropriate sanction, taking into account the Employee's record and any mitigating circumstances. The outcome and the reasons are given to the Employee in writing. If the Employee is dismissed, the Employee is informed of the right to refer a dispute to the CCMA within 30 days.

Suspension: where serious misconduct is alleged, the Company may suspend the Employee on full pay while it investigates, for no longer than is reasonably necessary, and may suspend access to Company systems during that period.
TXT],
            ['key' => 'separation', 'section' => 'schedule', 'sort' => 520, 'title' => 'Form of mutual separation agreement', 'body' => <<<'TXT'
This form is used only where both parties freely agree to end the employment. It must be given to the Employee at least three working days before signature, and may never be presented together with a threat of dismissal.

Termination by agreement: the parties agree that the Employee's employment terminates on ____________________ ("the Separation Date"). The employment ends by mutual agreement and not by dismissal or resignation, and neither party admits any wrongdoing.

Until the Separation Date the Employee shall either continue working and complete the handover in {schedule:handover}, or be released from duty on full pay after completing that handover.

On the Separation Date the Company shall pay the Employee, less PAYE and UIF:
- the basic salary up to the Separation Date;
- R______________ for ______ days of accrued annual leave not taken;
- any commission or bonus due; and
- a once-off separation payment of R______________, paid in recognition of the amicable separation and taxed as required by law.

By the Separation Date, the Employee shall return all Company property, hand over all files and open work, and delete all Company and customer information from personal devices and accounts. The confidentiality, intellectual property and non-solicitation clauses of the employment contract continue to apply.

Neither party shall make any untrue or damaging statement about the other. The Company may confirm that the Employee left by mutual agreement.

The Company shall issue a certificate of service, an IRP5 and the UIF declaration (UI-19) recording the true reason for termination. The Company makes no representation about the Employee's eligibility for UIF benefits.

Upon payment of the agreed amounts, the agreement is in full and final settlement of all claims arising from the employment and its termination, including any claim before the CCMA or any court, but not claims arising from the agreement itself, UIF benefits, or any right that may not be waived by law. Either party may apply to the CCMA to have it made an arbitration award in terms of section 142A of the LRA.
TXT],
            ['key' => 'handover', 'section' => 'schedule', 'sort' => 530, 'title' => 'Exit and handover checklist', 'body' => <<<'TXT'
This checklist is completed on every termination, whatever the reason, and the signed copy is kept on the Employee's personnel file.

| Item | Responsible | Deadline |
| Written status of all open work, updated in the KIT System | Employee | 3 working days before last day |
| Handover meeting with the person taking over the work | Employee and {reports_to} | 2 working days before last day |
| Introductions to key customers and partners by email | Employee | Before last day |
| Laptop, telephone, access card, samples and documents returned | Employee | Last day |
| Company and customer information deleted from personal devices and accounts, confirmed in writing | Employee | Last day |
| Access to email, KIT System, Trello, Google Drive and KAYISE OS closed; passwords changed | CEO | Last day |
| Leave balance confirmed and leave clearance issued | CEO | Last day |
| Final pay calculated and paid | CEO and bookkeeper | Within 7 days |
| Certificate of service, UI-19 and IRP5 issued | CEO | Within 7 days |
TXT],
        ];
    }

    /**
     * Role schedules by job-title slug. Each title gets a "roles" schedule; the
     * Business Developer also gets its reporting and commission rules.
     */
    protected function roles(): array
    {
        $role = fn (string $purpose, array $groups, string $targets) => [
            'key' => 'roles', 'section' => 'schedule', 'sort' => 10,
            'title' => '{job_title}: roles, responsibilities and targets',
            'body' => "Purpose of the position: ".$purpose."\n\n"
                .collect($groups)->map(fn ($items, $head) => $head.":\n- ".implode("\n- ", $items))->implode("\n\n")
                ."\n\n".$targets
                ."\n\nResults are assessed on a rolling three-month average, and targets may be changed only at a quarterly review, after consulting the Employee, and in writing.",
        ];

        return [
            'business-developer' => [
                ['key' => 'bd_reporting', 'sort' => 75, 'title' => 'Monthly business development reporting', 'body' => <<<'TXT'
By no later than the third working day of each month, the Employee shall submit to the CEO, by email, a monthly business development report in the form and with the content set out in {schedule:bd_report}, covering the previous month and the Financial Year to date.

The purpose of the report is to enable the Company to track whether it is meeting its overall goal for the Financial Year. The CEO sets that goal in writing at the start of each Financial Year.
TXT],
                ['key' => 'commission', 'sort' => 115, 'title' => 'Commission', 'body' => <<<'TXT'
In addition to the basic salary, the Employee earns commission in accordance with {schedule:commission}.

The Employee agrees that a commission reversal under {schedule:commission} may be deducted from commission only and never from the basic salary.

Leave pay includes the basic salary and the Employee's average commission over the preceding 13 weeks.
TXT],
                ['key' => 'customers', 'sort' => 195, 'title' => 'Customers and leads', 'body' => <<<'TXT'
Every customer, prospect and lead the Employee deals with in the course of employment is a customer, prospect or lead of the Company, regardless of who introduced it.

Lead registration, house accounts and shared transactions are governed by {schedule:commission}.
TXT],
                [
                    'key' => 'roles', 'section' => 'schedule', 'sort' => 10,
                    'title' => 'Business Developer: roles, responsibilities and targets',
                    'body' => <<<'TXT'
Purpose of the position: the Business Developer grows the Company's paid revenue and long-term business by finding and winning new customers, growing existing accounts, building partnerships and funding opportunities, and giving the Company accurate monthly information on whether it is on track to meet its goal for the Financial Year. The Employee is measured on results and on the activity that produces them.

The Employee sells only the offerings on the current Price List, at those prices. At the Effective Date, the offerings are:

| Offering | Typical buyers |
| AI productivity workshop for adults (two-week intensive) | Companies, municipalities and professionals |
| Microsoft official training and certification | Corporate IT teams and government departments |
| Cisco Networking Academy courses | Companies, colleges and individuals |
| Short courses and customised corporate training | HR and skills development managers |
| KAYISE IT white-label learner management information system (LMIS) | Training providers and SETA-funded programmes |
| Software, mobile app and AI solution development | SMEs, government and NGOs |

New business:
- identify and research target sectors and organisations, including companies, municipalities, government departments, colleges and SMEs, in Mpumalanga and beyond;
- generate and qualify leads through visits, calls, email, LinkedIn, events and referrals;
- hold needs-analysis meetings with decision makers and translate their needs into proposals and quotations using the Company's templates and the Price List;
- follow up every proposal until the customer accepts or declines it, and obtain a signed order or purchase order; and
- hand over won transactions for invoicing and delivery, and follow up payment with the customer when requested.

Account growth:
- maintain regular contact with existing customers, confirm their satisfaction after delivery and identify further training or solution needs; and
- convert once-off customers into repeat customers, and obtain referrals and testimonials.

Partnerships, funding and tenders:
- identify partnership opportunities with colleges, SETAs, industry bodies, original equipment manufacturers and corporate skills development programmes, and brief the CEO on each;
- monitor eTenders, municipal and provincial procurement portals and funding calls, and report suitable opportunities with their closing dates; and
- support the preparation of tender documents, grant applications and partnership proposals under the CEO's direction.

Market intelligence and pipeline:
- gather and report customer feedback, competitor offerings and pricing, and requests for products the Company does not yet offer;
- represent the Company professionally at events, exhibitions and networking forums;
- record every lead, meeting, proposal and transaction in the KIT System by the end of each working day, with its stage, value and expected closing date; and
- attend the monthly review and propose actions to close any gap between results and targets.

Weekly activity targets:

| Activity | Target (minimum) | Evidence |
| New qualified conversations | 20 (15) | KIT System |
| Meetings with decision makers | 5 (3) | KIT System and calendar |
| Proposals or quotations sent | 3 (2) | Copies in KIT System |
| KIT System updated | Every working day | KIT System |
| Weekly report submitted | 1 | Email |

Monthly results targets: gross profit is counted only on sales for which the customer has paid in full, as defined in {schedule:commission}.

| Measure | Target per month | Minimum acceptable |
| Gross profit from paid sales | R30,000 | R18,000 |
| New paying customers | 2 | 1 |

By the end of the second month, the Employee shall maintain an open, qualified pipeline in the KIT System with a value of at least three times the monthly gross profit target.

Results are assessed on a rolling three-month average, so that a single slow month does not on its own trigger the steps in {schedule:performance}. Activity is assessed weekly. The Company may change targets only at a quarterly review, after consulting the Employee, and in writing.
TXT,
                ],
                [
                    'key' => 'bd_report', 'section' => 'schedule', 'sort' => 20,
                    'title' => 'Monthly business development report',
                    'body' => <<<'TXT'
The report is submitted to the CEO by email by the third working day of each month, using the Company's report template and figures from the KIT System. It covers the previous month and the Financial Year to date, and shows progress against the overall goal for the Financial Year.

| Section | What it must show |
| 1. Results against target | Revenue invoiced, revenue collected, gross profit from paid sales and new paying customers, against the monthly target and the Financial Year goal |
| 2. Pipeline | Number and rand value of opportunities at each stage, the forecast for the next three months, and pipeline value as a multiple of the monthly target |
| 3. Activity and conversion | Conversations, meetings and proposals against the weekly targets; conversion rates; average transaction value and days to close |
| 4. Won and lost transactions | Each transaction won or lost, with customer, offering and value and, for lost transactions, the reason |
| 5. Revenue by offering | Revenue and gross profit for each offering |
| 6. Lead sources | Where new leads came from and how many converted |
| 7. Partnerships, funding and tenders | Opportunities identified, submitted, pending and won, with closing dates and next steps |
| 8. Collections | Unpaid invoices on the Employee's sales, their age and the follow-up done |
| 9. Market intelligence | Customer feedback, competitor activity and pricing, and product requests |
| 10. Plan for the next month | Priority target accounts, transactions expected to close and support required from the CEO |
| 11. Risks and obstacles | Anything likely to prevent the Company from meeting its targets, with a proposed solution |

The CEO and the Employee discuss the report at the monthly review held under {schedule:performance}.
TXT,
                ],
                [
                    'key' => 'commission', 'section' => 'schedule', 'sort' => 30,
                    'title' => 'Commission and lead rules',
                    'body' => <<<'TXT'
Definitions: "Gross profit" means the invoice value excluding VAT, less the direct cost shown for that offering on the Price List. "Paid sale" means a sale for which the Company has received payment in full. "New customer" means a customer that has not bought from the Company in the 12 months before the Employee registered it in the KIT System. "House account" means a customer or prospect on the house-account list issued by the CEO.

Lead registration: a lead belongs to the Employee once registered in the KIT System with a named contact person and the date of first contact, provided that no other person at the Company registered it in the preceding 90 days. A registration remains valid for 90 days and continues for as long as genuine activity is recorded on the lead at least every 30 days. Disputes about ownership of a lead are decided by the CEO in writing.

No commission is paid on house accounts (unless the CEO assigns one to the Employee in writing), on SETA or other grant funding, on tenders, or on any sale concluded below the approved price without prior written approval.

Shared transactions: where the CEO or another employee performs a substantial part of the work on a transaction, the split of commission is agreed in writing when the transaction is registered. If no split is agreed, the Employee earns 50% of the commission on that transaction.

Commission is calculated monthly on the gross profit from paid sales in that month, at the following rates on each portion:

| Gross profit from paid sales in the month | Rate on that portion |
| R0 to R25,000 | 4% |
| R25,001 to R50,000 | 7% |
| Above R50,000 | 10% |

By way of example, gross profit of R30,000 in a month earns commission of R1,350, being 4% of R25,000 (R1,000) plus 7% of R5,000 (R350).

New-customer bonus: the Company pays a bonus of R300 for each new customer once that customer's first invoice has been paid in full.

Discounts: the Employee may grant a discount of up to 5% off the Price List. Any greater discount requires the CEO's written approval before it is offered. Every discount reduces the gross profit on which commission is calculated.

Commission reversal: if a customer receives a refund or credit note, or cancels, within 90 days after payment, the commission on that portion is reversed and deducted from the Employee's next commission payment only, never from the basic salary. The Employee consents to this deduction in terms of section 34 of the BCEA.

Payment: commission on sales paid during a month is paid with the following month's salary, together with a statement listing each sale, its gross profit and the commission earned. After the employment ends, the Employee remains entitled to commission on transactions for which a signed order was received before the last working day, provided that the customer pays within 90 days after that day.

Commission is included in the calculation of leave pay and UIF contributions. The rates and rules in this Schedule are reviewed quarterly; changes apply only to future months, must be agreed in writing and are never applied retrospectively.
TXT,
                ],
            ],
            'sales-consultant' => [$role(
                'the Sales Consultant converts enquiries and leads into paid sales of the Company\'s training and technology offerings, and keeps customers informed and satisfied through to payment.',
                [
                    'Sales' => ['respond to every inbound enquiry within one working day', 'qualify leads and book needs-analysis meetings', 'prepare quotations from the approved Price List and follow them up until accepted or declined', 'register every lead and transaction in the KIT System on the same day'],
                    'Customer care' => ['confirm enrolment and payment details with customers', 'follow up overdue payments when requested', 'collect feedback and testimonials after delivery'],
                ],
                "Targets:\n\n| Measure | Target | Minimum |\n| Qualified conversations per week | 15 | 10 |\n| Quotations sent per week | 3 | 2 |\n| Paid sales per month | R25,000 | R15,000 |"
            )],
            'business-advisor' => [$role(
                'the Business Advisor advises SME, entrepreneur and programme clients on business planning, compliance and digital adoption, and supports the delivery of the Company\'s advisory and enterprise development programmes.',
                [
                    'Advisory delivery' => ['conduct diagnostic assessments of client businesses', 'prepare business plans, compliance checklists and action plans', 'hold scheduled coaching sessions and record each session in the KIT System', 'refer clients to suitable Company training and technology offerings'],
                    'Programme support' => ['track client progress against programme milestones', 'prepare monthly programme and impact reports', 'support the preparation of proposals and funding applications'],
                ],
                "Targets:\n\n| Measure | Target |\n| Active clients supported per month | 10 |\n| Coaching sessions recorded per month | 20 |\n| Client action plans delivered on time | 90% |"
            )],
            'communications' => [$role(
                'the Communications officer manages the Company\'s internal and external communication, brand voice and content, so that customers, partners and learners receive clear, timely and consistent information.',
                [
                    'Content and channels' => ['plan and publish the monthly content calendar across the website, LinkedIn, Facebook, Instagram and WhatsApp channels', 'write news posts, announcements, case studies and newsletters', 'maintain brand consistency in all published material'],
                    'Stakeholder communication' => ['draft customer, learner and partner communications for approval', 'coordinate event communication and photography', 'monitor and respond to social media messages within one working day'],
                    'Reporting' => ['report monthly on reach, engagement and leads generated by each channel'],
                ],
                "Targets:\n\n| Measure | Target |\n| Posts published per week | 5 |\n| Newsletter or announcement per month | 1 |\n| Monthly communications report | By the 3rd working day |"
            )],
            'project-manager' => [$role(
                'the Project Manager plans, delivers and closes customer projects on time, within budget and to the agreed scope, and keeps the CEO and customers informed of progress and risks.',
                [
                    'Planning' => ['prepare project plans, timelines, budgets and resource schedules for approval', 'agree scope, milestones and acceptance criteria with customers in writing'],
                    'Delivery' => ['coordinate staff, facilitators and subcontractors', 'track progress in Trello and the KIT System and hold weekly status meetings', 'manage changes to scope through written change requests', 'identify risks and issues early and escalate them to the CEO'],
                    'Close-out' => ['obtain signed customer acceptance', 'confirm invoicing milestones with the bookkeeper', 'prepare a close-out report with lessons learnt'],
                ],
                "Targets:\n\n| Measure | Target |\n| Milestones delivered on time | 90% |\n| Projects within approved budget | 95% |\n| Weekly status report | Every Friday |"
            )],
            'programme-manager' => [$role(
                'the Programme Manager runs the Company\'s learnership, internship and skills programmes, so that learners are recruited, trained, assessed and reported on in line with funder and SETA requirements.',
                [
                    'Programme delivery' => ['plan programme schedules, cohorts and facilitator allocations', 'oversee learner recruitment, induction, attendance and stipend records', 'ensure learner records are accurate and current in the LMIS'],
                    'Compliance and reporting' => ['prepare funder, SETA and partner reports by their due dates', 'maintain portfolios of evidence and moderation records', 'manage host-employer relationships and workplace placements'],
                    'Quality' => ['track completion, pass and placement rates and propose improvements'],
                ],
                "Targets:\n\n| Measure | Target |\n| Learner attendance | 90% |\n| Funder reports submitted on time | 100% |\n| Programme completion rate | 85% |"
            )],
            'operations-manager' => [$role(
                'the Operations Manager keeps the Company running efficiently by managing administration, finance support, procurement, facilities and internal processes.',
                [
                    'Administration and finance support' => ['oversee invoicing, supplier payments and petty cash with the bookkeeper', 'maintain staff records, leave registers and contracts', 'keep company compliance documents (tax, B-BBEE, CIPC, COIDA) current'],
                    'Operations' => ['manage procurement, assets and facilities', 'document and improve internal processes and templates', 'coordinate logistics for training and events'],
                    'Reporting' => ['report monthly on operational performance, cash position and compliance status'],
                ],
                "Targets:\n\n| Measure | Target |\n| Supplier payments on due date | 100% |\n| Compliance documents current | 100% |\n| Monthly operations report | By the 5th working day |"
            )],
            'iot-specialist' => [$role(
                'the IoT Specialist designs, builds, installs and supports Internet of Things and embedded solutions for customers and for the Company\'s training programmes.',
                [
                    'Solution delivery' => ['analyse customer requirements and propose IoT architectures', 'build and test prototypes, firmware and sensor integrations', 'install, configure and document deployed devices and dashboards'],
                    'Support and training' => ['provide second-line support on deployed solutions', 'develop and facilitate IoT training content', 'keep technical documentation and source code in Company repositories'],
                ],
                "Targets:\n\n| Measure | Target |\n| Project tasks delivered on schedule | 90% |\n| Support tickets resolved within 2 working days | 85% |\n| Documentation complete at handover | 100% |"
            )],
            'software-dev-intern' => [$role(
                'the Software Development Intern gains practical experience by contributing to the Company\'s software, web and mobile projects under the guidance of a mentor.',
                [
                    'Development' => ['complete assigned development tasks in Laravel, JavaScript and related technologies', 'write clean, tested code and submit it for review through the Company\'s repositories', 'fix bugs and update documentation'],
                    'Learning' => ['attend mentoring sessions and complete agreed learning modules', 'keep a weekly logbook of work and skills gained', 'present work to the team at the end of each month'],
                ],
                "Targets:\n\n| Measure | Target |\n| Assigned tasks completed per sprint | 80% |\n| Weekly logbook submitted | Every Friday |\n| Monthly mentor review | Satisfactory |"
            )],
            'marketing-intern' => [$role(
                'the Marketing Intern gains practical experience by supporting the Company\'s marketing, content and lead-generation activities under the guidance of a mentor.',
                [
                    'Marketing support' => ['draft social media posts, graphics and short videos for approval', 'maintain the content calendar and publishing schedule', 'support events, campaigns and learner recruitment drives'],
                    'Learning' => ['attend mentoring sessions and complete agreed learning modules', 'keep a weekly logbook of work and skills gained', 'report weekly on campaign results'],
                ],
                "Targets:\n\n| Measure | Target |\n| Content pieces drafted per week | 5 |\n| Weekly logbook submitted | Every Friday |\n| Monthly mentor review | Satisfactory |"
            )],
            'founder-ceo' => [$role(
                'the Chief Executive Officer leads the Company, sets its strategy and annual goals, and is accountable to the board for its performance, governance and compliance.',
                [
                    'Leadership' => ['set the annual strategy, budget and Financial Year goals', 'lead and develop the management team and staff', 'represent the Company with customers, funders, partners and government'],
                    'Governance' => ['ensure statutory, tax and labour compliance', 'approve contracts, pricing and major expenditure', 'report to the board on performance and risk'],
                ],
                "Targets: as set by the board for each Financial Year."
            )],
        ];
    }
}
