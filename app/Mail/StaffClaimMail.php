<?php

namespace App\Mail;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StaffClaimMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Employee $employee,
        public string $claimUrl,
        public string $deliveryEmail,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address', 'noreply@kayiseit.com'),
                config('mail.from.name', 'KAYISE IT')
            ),
            subject: 'Claim your KAYISE IT staff profile',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.staff_claim',
            text: 'emails.staff_claim_text',
        );
    }
}
