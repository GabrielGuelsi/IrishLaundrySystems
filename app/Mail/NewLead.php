<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells ILS that someone asked for a guide or signed up to the newsletter. */
class NewLead extends Mailable
{
    public function __construct(public Lead $lead)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->lead->type === 'download' ? 'Guide requested — '.$this->lead->resource_title : 'New newsletter sign-up',
            replyTo: [new Address($this->lead->email, $this->lead->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-lead');
    }
}
