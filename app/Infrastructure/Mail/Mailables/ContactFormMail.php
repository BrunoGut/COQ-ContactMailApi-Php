<?php

declare(strict_types=1);

namespace App\Infrastructure\Mail\Mailables;

use App\Domain\Contact\Entities\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class ContactFormMail extends Mailable
{
    public function __construct(
        public readonly ContactMessage $contactMessage,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address(
                    $this->contactMessage->email()->value(),
                    $this->contactMessage->name()->value(),
                ),
            ],
            subject: 'Nuevo mensaje desde el formulario de contacto',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form',
            with: [
                'name' => $this->contactMessage->name()->value(),
                'email' => $this->contactMessage->email()->value(),
                'messageText' => $this->contactMessage->text()->value(),
                'sentAt' => $this->contactMessage->sentAt()->format('d/m/Y H:i:s'),
            ],
        );
    }
}
