<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HelpRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $helpData;

    /**
     * Create a new message instance.
     */
    public function __construct($helpData)
    {
        $this->helpData = $helpData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Help Request - ' . $this->helpData['subject'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.help-request',
            with: [
                'name' => $this->helpData['name'],
                'email' => $this->helpData['email'],
                'subject' => $this->helpData['subject'],
                'message' => $this->helpData['message'],
            ],
        );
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

