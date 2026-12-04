<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * One mailable for contract and leave notices: a view under emails/hr,
 * its data, and an optional generated PDF.
 */
class HrNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $subjectLine,
        public string $template,
        public array $data = [],
        public ?string $pdfBinary = null,
        public ?string $pdfName = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address', 'info@kayiseit.com'), config('mail.from.name', 'KAYISE IT')),
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.hr.'.$this->template, with: $this->data);
    }

    public function attachments(): array
    {
        if (! $this->pdfBinary) {
            return [];
        }

        return [Attachment::fromData(fn () => $this->pdfBinary, $this->pdfName ?: 'document.pdf')->withMime('application/pdf')];
    }
}
