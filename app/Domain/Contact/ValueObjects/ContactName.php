<?php

declare(strict_types=1);

namespace App\Domain\Contact\ValueObjects;

use InvalidArgumentException;

final readonly class ContactName
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if ($value === '' || mb_strlen($value) < 3 || mb_strlen($value) > 120) {
            throw new InvalidArgumentException('Invalid contact name.');
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
