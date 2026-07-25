<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WebsiteDown extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $url) {}

    public function envelope(): Envelope
    {
        $message = "{$this->url} is down!";

        return new Envelope(
            from: new Address('do-not-reply@example.com', config('app.name')),
            subject: $message,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.website-down',
            with: ['message' => "{$this->url} is down!"],
        );
    }
}
