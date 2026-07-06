---
name: laravel-mail-api-arquitectura
description: Usar esta skill cuando se construya o modifique una API backend en Laravel aplicando arquitectura limpia, arquitectura hexagonal, clean code, casos de uso estilo CQRS, DTOs, interfaces y adaptadores de infraestructura.
---

# Skill: Arquitectura Laravel para API de envío de mails

## Objetivo

Construir una API backend en Laravel para enviar correos desde el formulario de contacto del Centro de Ojos Quilmes, manteniendo una arquitectura limpia, ordenada y similar a los proyectos .NET del usuario.

El backend debe ser independiente del frontend React. El frontend solo debe consumir esta API por HTTP.

## Estilo arquitectónico

Usar una arquitectura simplificada basada en arquitectura hexagonal / clean architecture:

- **Domain**: entidades puras, value objects y reglas del dominio.
- **Application**: DTOs, casos de uso, interfaces y lógica propia de aplicación.
- **Infrastructure**: implementaciones concretas externas, como Laravel Mail, SMTP, logging y servicios del framework.
- **Http/API**: controllers, requests, routes, middleware y respuestas JSON.

No colocar lógica de negocio directamente en controllers.

No hacer que el controller llame directamente a Laravel Mail.

La dirección de dependencias debe ser:

```txt
Http/API → Application → Domain
Infrastructure → Application interfaces
```

La capa Application debe depender de interfaces, no de servicios concretos de Laravel.

## Estructura sugerida

Usar esta estructura salvo que el proyecto existente ya tenga una estructura compatible:

```txt
app/
├── Domain/
│   └── Contact/
│       ├── Entities/
│       │   └── ContactMessage.php
│       └── ValueObjects/
│           ├── ContactName.php
│           ├── ContactEmail.php
│           └── ContactText.php
│
├── Application/
│   └── Contact/
│       ├── DTOs/
│       │   ├── SendContactMailInput.php
│       │   └── SendContactMailResult.php
│       ├── Interfaces/
│       │   └── ContactMailSenderInterface.php
│       └── UseCases/
│           └── SendContactMailUseCase.php
│
├── Infrastructure/
│   └── Mail/
│       ├── LaravelContactMailSender.php
│       └── Mailables/
│           └── ContactFormMail.php
│
└── Http/
    ├── Controllers/
    │   └── ContactMailController.php
    ├── Requests/
    │   └── SendContactMailRequest.php
    └── Resources/
        └── ApiResponse.php
```

## Enfoque CQRS

Esta API solo necesita una operación de escritura: enviar un correo de contacto.

Tratar `SendContactMailUseCase` como un caso de uso estilo command.

No sobreingenierizar con command bus, query bus, mediator o handlers salvo que el usuario lo pida explícitamente.

Nombres preferidos:

```txt
SendContactMailUseCase
SendContactMailInput
SendContactMailResult
ContactMailSenderInterface
LaravelContactMailSender
```

Evitar:

```txt
SendContactMailCommandHandler
QueryBus
CommandBus
Mediator
```

salvo pedido explícito.

## Caso de uso principal

El caso de uso debe:

1. Recibir un `SendContactMailInput`.
2. Validar reglas de aplicación si corresponde.
3. Crear un objeto de dominio `ContactMessage`.
4. Llamar a `ContactMailSenderInterface`.
5. Retornar un `SendContactMailResult`.

El caso de uso no debe conocer HTTP, Laravel Request, Laravel Response, SMTP, Vercel ni detalles del framework.

## Responsabilidades del controller

El controller solo debe:

1. Recibir la request HTTP.
2. Usar un Laravel Form Request para validar.
3. Mapear los datos a `SendContactMailInput`.
4. Ejecutar `SendContactMailUseCase`.
5. Retornar una respuesta JSON.

Respuesta exitosa esperada:

```json
{
  "success": true,
  "message": "Mensaje enviado correctamente"
}
```

Respuesta de error esperada:

```json
{
  "success": false,
  "message": "Error al enviar el mensaje, por favor intente nuevamente"
}
```

## Inyección de dependencias

Vincular la interfaz de Application con la implementación de Infrastructure en un service provider.

Ejemplo:

```php
$this->app->bind(
    ContactMailSenderInterface::class,
    LaravelContactMailSender::class
);
```

Usar dependency injection en todos los casos posibles.

No instanciar servicios concretos manualmente dentro de controllers o use cases.

## Implementación del mail

Usar Laravel Mail y una clase Mailable.

Crear una clase Mailable para el email del formulario de contacto.

El adaptador de infraestructura `LaravelContactMailSender` debe invocar el servicio de mail de Laravel.

El email debe incluir:

- Nombre y apellido.
- Email del usuario.
- Fecha/hora del envío.
- Mensaje.

El email debe configurar `replyTo` usando el email y nombre enviados por el usuario.

## Variables de entorno

Usar `.env` para la configuración de mail.

No hardcodear usuarios SMTP, contraseñas, API keys ni direcciones destino.

Variables requeridas:

```env
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="Centro de Ojos Quilmes"
CONTACT_MAIL_TO=info@centrodeojosquilmes.com.ar
FRONTEND_URL=https://centrodeojosquilmes.com.ar
```

## Tests

Agregar tests de feature para el endpoint.

Probar como mínimo:

1. Request válida devuelve 200 y `success: true`.
2. Falta `nombre` y devuelve error de validación.
3. Email inválido devuelve error de validación.
4. Falta `mensaje` y devuelve error de validación.
5. Se dispara el envío usando `Mail::fake()`.

No enviar correos reales en tests.

## Estilo de código

Usar tipado estricto cuando sea posible.

Usar typed properties y constructor property promotion.

Mantener clases pequeñas.

Usar nombres significativos.

Usar español para campos visibles del formulario, como `nombre`, `email` y `mensaje`.

Usar inglés para nombres internos de clases, capas y arquitectura.

## Endpoint final esperado

```txt
POST /api/contact/mail
```

Body:

```json
{
  "nombre": "Juan Pérez",
  "email": "juan@email.com",
  "mensaje": "Hola, quiero consultar por un turno."
}
```

Respuesta exitosa:

```json
{
  "success": true,
  "message": "Mensaje enviado correctamente"
}
```
