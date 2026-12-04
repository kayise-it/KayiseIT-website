<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f4ff;border-radius:8px;margin:18px 0;">
<tr><td style="padding:16px 20px;color:#263a57;font-size:14px;line-height:1.8;">
    <strong>Reference:</strong> {{ $contract->reference }}<br>
    <strong>Position:</strong> {{ $contract->job_title_name }}<br>
    <strong>Type:</strong> {{ $contract->typeLabel() }}<br>
    <strong>Start date:</strong> {{ $contract->effective_date->format('j F Y') }}@if($contract->end_date)<br><strong>End date:</strong> {{ $contract->end_date->format('j F Y') }}@endif
</td></tr></table>
