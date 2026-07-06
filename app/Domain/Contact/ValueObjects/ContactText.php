<?php

declare(strict_types=1);

namespace App\Domain\Contact\ValueObjects;

use InvalidArgumentException;

final readonly class ContactText
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if ($value === '' || mb_strlen($value) > 3000) {
            throw new InvalidArgumentException('Invalid contact message.');
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
