<?php

declare(strict_types=1);

namespace App\Application\Contact\DTOs;

final readonly class SendContactMailResult
{
    private function __construct(
        public bool $success,
        public string $message,
    ) {}

    public static function sent(): self
    {
        return new self(true, 'Mensaje enviado correctamente');
    }
}
