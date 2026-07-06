<?php

declare(strict_types=1);

namespace App\Application\Contact\DTOs;

final readonly class SendContactMailInput
{
    public function __construct(
        public string $nombre,
        public string $email,
        public string $mensaje,
    ) {}
}
