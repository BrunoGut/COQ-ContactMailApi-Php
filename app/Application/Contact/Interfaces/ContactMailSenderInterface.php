<?php

declare(strict_types=1);

namespace App\Application\Contact\Interfaces;

use App\Domain\Contact\Entities\ContactMessage;

interface ContactMailSenderInterface
{
    public function send(ContactMessage $message): void;
}
