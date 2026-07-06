# Prompt para Codex

Necesito que desarrolles una API backend independiente en Laravel para reemplazar EmailJS en el formulario de contacto del sitio web del Centro de Ojos Quilmes.

Antes de modificar código, leé y aplicá estas skills:

- `laravel-mail-api-arquitectura`
- `laravel-contrato-formulario-contacto`
- `laravel-seguridad-validacion`

También respetá las reglas del archivo `AGENTS.md`.

## Importante

No configures deploy.

No configures Vercel.

No crees `vercel.json`.

No crees `api/index.php` para Vercel.

No crees Dockerfile.

No configures Render, Railway, Vercel ni ninguna plataforma específica.

No uses base de datos.

No uses queues.

No uses sesiones.

No uses autenticación.

Solo desarrollá el servicio backend de envío de mails en Laravel.

El objetivo es que el backend quede limpio, ordenado y funcional. El alojamiento se resolverá después según el hosting disponible.

## Contexto del frontend actual

El componente React usa `react-hook-form` y actualmente envía el mail con EmailJS.

Los campos del formulario son:

```js
data.nombre
data.email
data.mensaje
```

Quiero eliminar EmailJS del frontend y reemplazarlo por una llamada HTTP al backend Laravel.

## Objetivo

Crear una API Laravel independiente que reciba los datos del formulario y envíe un correo usando Laravel Mail por SMTP.

El backend debe respetar arquitectura limpia / hexagonal, similar a la arquitectura utilizada en proyectos .NET.

## Endpoint requerido

```txt
POST /api/contact/mail
```

## Body esperado

```json
{
  "nombre": "Nombre y apellido",
  "email": "usuario@email.com",
  "mensaje": "Mensaje escrito por el usuario"
}
```

## Respuesta exitosa

```json
{
  "success": true,
  "message": "Mensaje enviado correctamente"
}
```

## Respuesta de validación

```json
{
  "success": false,
  "message": "Los datos enviados no son válidos",
  "errors": {
    "nombre": ["El nombre es obligatorio"],
    "email": ["Formato de email inválido"],
    "mensaje": ["El mensaje es obligatorio"]
  }
}
```

## Respuesta de error inesperado

```json
{
  "success": false,
  "message": "Error al enviar el mensaje, por favor intente nuevamente"
}
```

## Requisitos técnicos

1. Usar Laravel como framework.
2. Mantener arquitectura limpia / hexagonal.
3. Separar Domain, Application, Infrastructure y Http/API.
4. Usar DTOs.
5. Usar un UseCase llamado `SendContactMailUseCase`.
6. Usar una interfaz `ContactMailSenderInterface`.
7. Implementar el envío real con Laravel Mail en Infrastructure.
8. Crear un Mailable para el email del formulario.
9. Validar con un Form Request.
10. Usar mensajes de validación en español.
11. Configurar CORS para permitir el frontend:
    - `https://centrodeojosquilmes.com.ar`
    - `https://www.centrodeojosquilmes.com.ar`
    - `http://localhost:5173`
12. Usar variables de entorno para SMTP y destinatario.
13. No hardcodear credenciales.
14. Agregar rate limiting al endpoint.
15. Agregar `.env.example`.
16. Agregar tests usando Laravel Mail fake.
17. No usar base de datos.
18. No usar queues.
19. No usar sesiones.
20. No usar autenticación.
21. Mantener la API stateless.
22. No agregar lógica de deploy.

## Arquitectura esperada

Crear o usar una estructura similar a esta:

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
    └── Requests/
        └── SendContactMailRequest.php
```

## Reglas de arquitectura

El controlador no debe tener lógica de negocio.

El controlador no debe enviar mails directamente.

El controlador debe recibir la request, mapear los datos al DTO de entrada y ejecutar el caso de uso.

El caso de uso debe depender de `ContactMailSenderInterface`, no de una implementación concreta.

La implementación concreta del envío debe estar en Infrastructure.

Usar inyección de dependencias.

Registrar el binding entre interfaz e implementación en un Service Provider.

Ejemplo conceptual:

```php
$this->app->bind(
    ContactMailSenderInterface::class,
    LaravelContactMailSender::class
);
```

## Validaciones esperadas

Usar un Form Request con estas reglas:

```php
'nombre' => ['required', 'string', 'min:3', 'max:120'],
'email' => ['required', 'email', 'max:160'],
'mensaje' => ['required', 'string', 'min:1', 'max:3000'],
```

Mensajes esperados:

```php
'nombre.required' => 'El nombre es obligatorio',
'nombre.min' => 'Debe tener al menos 3 caracteres',
'email.required' => 'El email es obligatorio',
'email.email' => 'Formato de email inválido',
'mensaje.required' => 'El mensaje es obligatorio',
```

## Envío del email

Usar Laravel Mail y un Mailable.

El email debe incluir:

- Nombre y apellido.
- Email del usuario.
- Fecha y hora del envío.
- Mensaje.

El remitente real debe ser `MAIL_FROM_ADDRESS`.

No usar el email ingresado por el usuario como remitente real.

Usar el email ingresado por el usuario como `replyTo`.

El destinatario debe salir de:

```env
CONTACT_MAIL_TO=info@centrodeojosquilmes.com.ar
```

## Variables de entorno esperadas

```env
APP_NAME="COQ Mail API"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="Centro de Ojos Quilmes"

CONTACT_MAIL_TO=info@centrodeojosquilmes.com.ar
FRONTEND_URL=https://centrodeojosquilmes.com.ar
LOCAL_FRONTEND_URL=http://localhost:5173
```

## CORS

Permitir únicamente estos orígenes:

```txt
https://centrodeojosquilmes.com.ar
https://www.centrodeojosquilmes.com.ar
http://localhost:5173
```

Métodos permitidos:

```txt
POST
OPTIONS
```

Headers permitidos:

```txt
Content-Type
Accept
Authorization
X-Requested-With
```

## Rate limiting

Agregar rate limiting al endpoint de contacto.

Límite sugerido:

```txt
5 requests por minuto por IP
```

Ejemplo:

```php
Route::post('/contact/mail', [ContactMailController::class, 'send'])
    ->middleware('throttle:5,1');
```

## Cambios en React

Después de implementar el backend, modificá el componente React para reemplazar EmailJS por `fetch`.

La llamada desde React debe usar:

```js
const API_URL = import.meta.env.VITE_CONTACT_API_URL;
```

Y enviar:

```js
{
  nombre: data.nombre,
  email: data.email,
  mensaje: data.mensaje
}
```

Para desarrollo local agregar al frontend:

```env
VITE_CONTACT_API_URL=http://localhost:8000
```

Para producción se cambiará por la URL real del backend cuando se defina el alojamiento.

No cambiar el diseño visual del formulario ni sus clases CSS.

No modificar textos visibles salvo que sea necesario para mantener los mismos mensajes actuales:

- Éxito: `Mensaje enviado correctamente`
- Error: `Error al enviar el mensaje, por favor intente nuevamente`

Eliminar el uso de EmailJS del componente React cuando el endpoint Laravel funcione.

Eliminar este import:

```js
import emailjs from "@emailjs/browser";
```

No dejar service ID, template ID ni public key de EmailJS en el código fuente.

## Tests esperados

Agregar tests para:

1. Request válida.
2. Nombre obligatorio.
3. Email inválido.
4. Mensaje obligatorio.
5. Mail enviado usando Laravel Mail fake.
6. Mail no enviado si la validación falla.

No enviar emails reales durante los tests.

## Cómo probar localmente

Al finalizar, indicá cómo ejecutar localmente:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Y cómo probar el endpoint con `curl`:

```bash
curl -X POST http://localhost:8000/api/contact/mail ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"nombre\":\"Test COQ\",\"email\":\"test@example.com\",\"mensaje\":\"Prueba desde Laravel\"}"
```

## Al finalizar, informar

1. Archivos creados.
2. Archivos modificados.
3. Variables de entorno necesarias.
4. Comandos para correr localmente.
5. Cómo probar el endpoint con curl.
6. Qué cambios se hicieron en React.
7. Qué quedó pendiente para el alojamiento definitivo.
