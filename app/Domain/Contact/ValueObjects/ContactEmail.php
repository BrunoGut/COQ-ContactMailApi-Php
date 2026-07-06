<?php

declare(strict_types=1);

namespace App\Domain\Contact\ValueObjects;

use InvalidArgumentException;

final readonly class ContactEmail
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if ($value === '' || mb_strlen($value) > 160 || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Invalid contact email.');
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
