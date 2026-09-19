<?php

namespace App\Mail;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReplyToContact extends Mailable
{
    use Queueable, SerializesModels;

    public string $replyMessage;

    public function __construct(public Message $contactMessage, string $replyMessage)
    {
        $this->replyMessage = $replyMessage;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Re: ' . ($this->contactMessage->subject ?: 'رسالتك'),
            replyTo: [new Address('hadeeliug@gmail.com', 'Hadeel Abed')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reply-to-contact',
            with: [
                'contactMessage' => $this->contactMessage,
                'replyMessage' => $this->replyMessage,
            ],
        );
    }
}