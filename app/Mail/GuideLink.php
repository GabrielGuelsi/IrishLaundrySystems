<?php

namespace App\Mail;

use App\Models\Lead;
use App\Models\Post;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sends the visitor the link to the guide they asked for. */
class GuideLink extends Mailable
{
    public function __construct(public Lead $lead, public Post $post)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your guide: '.$this->post->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.guide-link', with: ['link' => $this->post->signedDownloadUrl()]);
    }
}
