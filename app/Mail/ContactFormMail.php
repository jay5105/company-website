<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contactData;
    public $emailType;

    /**
     * Create a new message instance.
     */
    public function __construct($contactData, $emailType = 'admin')
    {
        $this->contactData = $contactData;
        $this->emailType = $emailType;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        if ($this->emailType === 'admin') {
            return new Envelope(
                subject: 'New Contact Form Submission - ' . $this->contactData['subject'],
            );
        } else {
            return new Envelope(
                subject: 'Thank you for contacting Prince IT Solution',
            );
        }
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        if ($this->emailType === 'admin') {
            return new Content(
                view: 'emails.contact-admin',
            );
        } else {
            return new Content(
                view: 'emails.contact-user',
            );
        }
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

