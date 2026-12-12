<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageMail extends Mailable
{
    /**
     * @param  array{name: string, email: string, subject: string, message: string}  $data
     */
    public function __construct(public array $data)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            // Replying to this email goes straight to the visitor.
            replyTo: [new Address($this->data['email'], $this->data['name'])],
            subject: '[Portfolio] ' . $this->data['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact');
    }
}