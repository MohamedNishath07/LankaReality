<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PropertyRequestStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $status,
        public string $title,
        public ?string $propertyUrl = null,
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = $this->status === 'approved'
            ? 'Your property request has been approved'
            : 'Update on your property request';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.property-request-status',
        );
    }
}
