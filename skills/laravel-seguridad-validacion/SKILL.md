---
name: laravel-seguridad-validacion
description: Usar esta skill cuando se agreguen validaciones, CORS, rate limiting, anti-spam, variables de entorno y manejo seguro de errores a la API Laravel de envío de mails.
---

# Skill: Seguridad y validación para API Laravel de contacto

## Objetivo

Proteger la API Laravel del formulario de contacto sin sobreingenierizarla.

## Protecciones requeridas

La API debe incluir:

- Validación server-side.
- CORS restringido al dominio del frontend.
- Credenciales SMTP solo en variables de entorno.
- Mensajes de error genéricos en producción.
- Logging de errores inesperados.
- Límites de tamaño mediante validación.
- Rate limiting simple.
- Campo honeypot anti-spam opcional si se solicita.

## No exponer información sensible

Nunca devolver estos valores en respuestas de la API:

- SMTP host.
- SMTP username.
- SMTP password.
- Stack traces.
- Valores de `.env`.
- Mensajes internos de excepciones en producción.

## Validación

Usar un Laravel Form Request.

Reglas:

```php
public function rules(): array
{
    return [
        'nombre' => ['required', 'string', 'min:3', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'mensaje' => ['required', 'string', 'min:1', 'max:3000'],
    ];
}
```

Mensajes:

```php
public function messages(): array
{
    return [
        'nombre.required' => 'El nombre es obligatorio',
        'nombre.min' => 'Debe tener al menos 3 caracteres',
        'email.required' => 'El email es obligatorio',
        'email.email' => 'Formato de email inválido',
        'mensaje.required' => 'El mensaje es obligatorio',
    ];
}
```

## Formato de errores

Usar un formato JSON consistente.

Error de validación:

```json
{
  "success": false,
  "message": "Los datos enviados no son válidos",
  "errors": {}
}
```

Error inesperado:

```json
{
  "success": false,
  "message": "Error al enviar el mensaje, por favor intente nuevamente"
}
```

## Rate limiting

Agregar un throttle simple a la ruta.

Límite sugerido:

```txt
5 requests por minuto por IP
```

Ejemplo:

```php
Route::post('/contact/mail', [ContactMailController::class, 'send'])
    ->middleware('throttle:5,1');
```

## Honeypot opcional

Si se agrega anti-spam honeypot, usar un campo oculto opcional llamado `website`.

Si `website` no está vacío, devolver success sin enviar el email.

Esto bloquea bots básicos sin afectar usuarios reales.

No agregar CAPTCHA salvo pedido explícito.

## Logging

Loguear excepciones inesperadas con el logger de Laravel.

No loguear contraseñas SMTP, headers con secretos ni valores sensibles de entorno.

Es aceptable loguear:

- Tipo de error.
- Mensaje general.
- IP del request.
- Email enviado por el usuario.
- Timestamp.

## Seguridad del mail

Usar `replyTo` con el email enviado por el usuario.

No usar el email enviado por el usuario como `from`.

Usar un email verificado del dominio como `from`, por ejemplo:

```env
MAIL_FROM_ADDRESS=info@centrodeojosquilmes.com.ar
```

## Tests

Agregar tests para:

- Request válida.
- Error de validación.
- Mail enviado usando `Mail::fake()`.
- Mail no enviado cuando falla la validación.
- Rate limit si es práctico.
