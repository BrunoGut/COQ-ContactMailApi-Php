<?php

declare(strict_types=1);

namespace App\Application\Contact\UseCases;

use App\Application\Contact\DTOs\SendContactMailInput;
use App\Application\Contact\DTOs\SendContactMailResult;
use App\Application\Contact\Interfaces\ContactMailSenderInterface;
use App\Domain\Contact\Entities\ContactMessage;

final readonly class SendContactMailUseCase
{
    public function __construct(
        private ContactMailSenderInterface $mailSender,
    ) {}

    public function execute(SendContactMailInput $input): SendContactMailResult
    {
        $message = ContactMessage::create(
            $input->nombre,
            $input->email,
            $input->mensaje,
        );

        $this->mailSender->send($message);

        return SendContactMailResult::sent();
    }
}
