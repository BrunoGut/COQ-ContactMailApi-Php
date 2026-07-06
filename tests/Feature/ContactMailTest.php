<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Infrastructure\Mail\Mailables\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMailTest extends TestCase
{
    public function test_valid_request_returns_success_response(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/contact/mail', $this->validPayload());

        $response
            ->assertOk()
            ->assertExactJson([
                'success' => true,
                'message' => 'Mensaje enviado correctamente',
            ]);
    }

    public function test_nombre_is_required(): void
    {
        Mail::fake();

        $payload = $this->validPayload();
        unset($payload['nombre']);

        $response = $this->postJson('/api/contact/mail', $payload);

        $response
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Los datos enviados no son válidos')
            ->assertJsonValidationErrors(['nombre']);
    }

    public function test_email_must_be_valid(): void
    {
        Mail::fake();

        $payload = $this->validPayload([
            'email' => 'email-invalido',
        ]);

        $response = $this->postJson('/api/contact/mail', $payload);

        $response
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_mensaje_is_required(): void
    {
        Mail::fake();

        $payload = $this->validPayload();
        unset($payload['mensaje']);

        $response = $this->postJson('/api/contact/mail', $payload);

        $response
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['mensaje']);
    }

    public function test_mail_is_sent_using_laravel_mail(): void
    {
        Mail::fake();

        $this->postJson('/api/contact/mail', $this->validPayload())
            ->assertOk();

        Mail::assertSent(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('info@centrodeojosquilmes.com.ar')
                && $mail->contactMessage->name()->value() === 'Test COQ'
                && $mail->contactMessage->email()->value() === 'test@example.com'
                && $mail->contactMessage->text()->value() === 'Prueba desde Laravel';
        });
    }

    public function test_mail_is_not_sent_when_validation_fails(): void
    {
        Mail::fake();

        $payload = $this->validPayload([
            'email' => 'email-invalido',
        ]);

        $this->postJson('/api/contact/mail', $payload)
            ->assertUnprocessable();

        Mail::assertNothingSent();
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nombre' => 'Test COQ',
            'email' => 'test@example.com',
            'mensaje' => 'Prueba desde Laravel',
        ], $overrides);
    }
}
