# AGENTS.md

## Proyecto

Este repositorio contiene la API backend para el formulario de contacto del Centro de Ojos Quilmes.

El frontend React es un proyecto separado.

Este backend recibe los datos del formulario de contacto y envía un email usando Laravel Mail.

## Objetivo principal

Construir una API Laravel limpia, mantenible y segura para enviar emails desde el formulario de contacto.

## Reglas de arquitectura

Seguir una arquitectura simplificada basada en clean architecture / arquitectura hexagonal.

Usar estas capas:

- **Domain**: entidades y value objects.
- **Application**: DTOs, interfaces y casos de uso.
- **Infrastructure**: implementación de Laravel Mail, adaptador SMTP e integraciones concretas.
- **Http/API**: controllers, requests, routes, middleware y respuestas JSON.

No colocar lógica de negocio en controllers.

No llamar directamente a Laravel Mail desde controllers.

Usar dependency injection.

Vincular interfaces con implementaciones concretas en un service provider.

## Estilo CQRS

Enviar un email de contacto es un caso de uso de escritura, estilo command.

Usar `SendContactMailUseCase`.

No introducir command bus, query bus, mediator, handlers ni abstracciones innecesarias salvo que se solicite explícitamente.

## Contrato de API

Endpoint:

```txt
POST /api/contact/mail
```

Body:

```json
{
  "nombre": "Nombre y apellido",
  "email": "usuario@email.com",
  "mensaje": "Mensaje del usuario"
}
```

Respuesta exitosa:

```json
{
  "success": true,
  "message": "Mensaje enviado correctamente"
}
```

Respuesta de error:

```json
{
  "success": false,
  "message": "Error al enviar el mensaje, por favor intente nuevamente"
}
```

## Compatibilidad con el frontend

El frontend React actual usa estos campos:

- `nombre`
- `email`
- `mensaje`

No renombrarlos en el contrato de la API.

El frontend va a reemplazar EmailJS por una llamada `fetch`.

## Seguridad

Nunca hardcodear secretos.

Usar `.env` para todas las variables SMTP y de deploy.

Nunca exponer stack traces, credenciales SMTP ni detalles internos en respuestas de producción.

Configurar CORS restringido a:

```txt
https://centrodeojosquilmes.com.ar
https://www.centrodeojosquilmes.com.ar
http://localhost:5173
```

Usar rate limiting en el endpoint de contacto.

## Reglas de envío de mail

Usar Laravel Mail y una clase Mailable.

Usar un email del dominio configurado como `from`.

Usar el email enviado por el usuario como `replyTo`.

Enviar el email a:

```env
CONTACT_MAIL_TO=info@centrodeojosquilmes.com.ar
```

## Deploy

Destino primario:

```txt
Vercel
```

Usar un runtime PHP compatible con Vercel.

Mantener la app stateless.

No usar queues, sesiones, almacenamiento local persistente ni base de datos para esta API.

## Tests

Agregar tests Laravel para:

- Request exitosa.
- Errores de validación.
- Mail enviado usando `Mail::fake()`.
- Mail no enviado cuando falla la validación.

No enviar emails reales en tests automatizados.

## Calidad de código

Usar PHP tipado.

Preferir clases pequeñas.

Usar nombres claros.

Evitar abstracciones innecesarias.

Mantener la solución práctica para una API pequeña de mails, respetando los límites entre capas.
