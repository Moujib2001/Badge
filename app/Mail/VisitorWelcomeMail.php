<?php

namespace App\Mail;

use App\Models\Visitor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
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
     * Define the email subject.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bienvenue au RefrigAir Expo 2027 !',
        );
    }

    /**
     * Define the email content.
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
     * Attach the QR code as a file.
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->qrCode, 'qrcode.png')
                ->withMime('image/png'),
        ];
    }
}