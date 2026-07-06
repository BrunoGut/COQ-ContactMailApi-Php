<?php

declare(strict_types=1);

namespace App\Infrastructure\Mail;

use App\Application\Contact\Interfaces\ContactMailSenderInterface;
use App\Domain\Contact\Entities\ContactMessage;
use App\Infrastructure\Mail\Mailables\ContactFormMail;
use Illuminate\Contracts\Mail\Factory as MailFactory;
use RuntimeException;

final readonly class LaravelContactMailSender implements ContactMailSenderInterface
{
    public function __construct(
        private MailFactory $mail,
    ) {}

    public function send(ContactMessage $message): void
    {
        $recipient = config('contact.mail_to');

        if (! is_string($recipient) || trim($recipient) === '') {
            throw new RuntimeException('Contact mail recipient is not configured.');
        }

        $this->mail
            ->to($recipient)
            ->send(new ContactFormMail($message));
    }
}
