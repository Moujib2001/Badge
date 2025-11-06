<?php

namespace App\Mail;

use App\Models\Visitor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VisitorWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $visitor;
    public $qrCode;

    /**
     * Create a new message instance.
     */
    public function __construct(Visitor $visitor, $qrCode)
    {
        $this->visitor = $visitor;
        $this->qrCode = $qrCode;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('expo@smart-events.ma', 'RefrigAir Expo 2027'),
            subject: 'Bienvenue au RefrigAir Expo 2027 !',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.visitor-welcome',
            with: [
                'visitor' => $this->visitor,
                'qrCode' => $this->qrCode,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->qrCode, 'qrcode.png')
                ->withMime('image/png'),
        ];
    }
}