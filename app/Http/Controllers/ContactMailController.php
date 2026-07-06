<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Contact\DTOs\SendContactMailInput;
use App\Application\Contact\UseCases\SendContactMailUseCase;
use App\Http\Requests\SendContactMailRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

final class ContactMailController extends Controller
{
    public function __construct(
        private readonly SendContactMailUseCase $sendContactMailUseCase,
    ) {}

    public function send(SendContactMailRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $result = $this->sendContactMailUseCase->execute(new SendContactMailInput(
                nombre: $validated['nombre'],
                email: $validated['email'],
                mensaje: $validated['mensaje'],
            ));

            return response()->json([
                'success' => $result->success,
                'message' => $result->message,
            ]);
        } catch (Throwable $exception) {
            Log::error('Unexpected contact mail error.', [
                'exception' => $exception::class,
                'ip' => $request->ip(),
                'email' => $validated['email'] ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al enviar el mensaje, por favor intente nuevamente',
            ], 500);
        }
    }
}
