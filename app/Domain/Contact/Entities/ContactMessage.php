<?php

declare(strict_types=1);

namespace App\Domain\Contact\Entities;

use App\Domain\Contact\ValueObjects\ContactEmail;
use App\Domain\Contact\ValueObjects\ContactName;
use App\Domain\Contact\ValueObjects\ContactText;
use DateTimeImmutable;

final readonly class ContactMessage
{
    public function __construct(
        private ContactName $name,
        private ContactEmail $email,
        private ContactText $text,
        private DateTimeImmutable $sentAt,
    ) {}

    public static function create(string $name, string $email, string $text): self
    {
        return new self(
            new ContactName($name),
            new ContactEmail($email),
            new ContactText($text),
            new DateTimeImmutable,
        );
    }

    public function name(): ContactName
    {
        return $this->name;
    }

    public function email(): ContactEmail
    {
        return $this->email;
    }

    public function text(): ContactText
    {
        return $this->text;
    }

    public function sentAt(): DateTimeImmutable
    {
        return $this->sentAt;
    }
}
