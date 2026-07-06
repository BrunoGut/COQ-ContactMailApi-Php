---
name: laravel-contrato-formulario-contacto
description: Usar esta skill cuando se integre la API Laravel de envío de mails con el formulario de contacto React existente del Centro de Ojos Quilmes.
---

# Skill: Contrato entre formulario React y API Laravel

## Objetivo

Integrar el backend Laravel con el componente React existente `FormularioEmail`.

El formulario actual usa `react-hook-form` y EmailJS. El objetivo es reemplazar EmailJS por una llamada HTTP al backend Laravel.

## Campos actuales del frontend

El componente React envía estos campos:

```js
data.nombre
data.email
data.mensaje
```

El backend debe aceptar exactamente esos mismos nombres para evitar cambios innecesarios en el frontend.

## Contrato de API

Endpoint:

```txt
POST /api/contact/mail
```

Headers:

```txt
Content-Type: application/json
Accept: application/json
```

Body:

```json
{
  "nombre": "Nombre y apellido",
  "email": "usuario@email.com",
  "mensaje": "Mensaje escrito por el usuario"
}
```

Respuesta exitosa:

```json
{
  "success": true,
  "message": "Mensaje enviado correctamente"
}
```

Respuesta de validación:

```json
{
  "success": false,
  "message": "Los datos enviados no son válidos",
  "errors": {
    "nombre": ["El nombre es obligatorio"],
    "email": ["El email es obligatorio"],
    "mensaje": ["El mensaje es obligatorio"]
  }
}
```

Respuesta de error inesperado:

```json
{
  "success": false,
  "message": "Error al enviar el mensaje, por favor intente nuevamente"
}
```

## Reglas de validación

El Form Request de Laravel debe validar:

```php
'nombre' => ['required', 'string', 'min:3', 'max:120'],
'email' => ['required', 'email', 'max:160'],
'mensaje' => ['required', 'string', 'min:1', 'max:3000'],
```

Usar mensajes de validación en español.

## CORS

Permitir requests desde:

```txt
https://centrodeojosquilmes.com.ar
https://www.centrodeojosquilmes.com.ar
http://localhost:5173
```

Usar variables de entorno cuando sea posible:

```env
FRONTEND_URL=https://centrodeojosquilmes.com.ar
LOCAL_FRONTEND_URL=http://localhost:5173
```

No usar `*` en producción salvo pedido explícito.

## Migración del componente React

Reemplazar esta lógica de EmailJS:

```js
await emailjs.send(...)
```

por un `fetch` al backend.

Implementación esperada:

```js
const API_URL = import.meta.env.VITE_CONTACT_API_URL;

const response = await fetch(`${API_URL}/api/contact/mail`, {
  method: "POST",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
  body: JSON.stringify({
    nombre: data.nombre,
    email: data.email,
    mensaje: data.mensaje,
  }),
});

const result = await response.json();

if (!response.ok || !result.success) {
  throw new Error(result.message || "Error al enviar el mensaje");
}
```

Agregar esta variable de entorno en el frontend:

```env
VITE_CONTACT_API_URL=https://api.centrodeojosquilmes.com.ar
```

Para desarrollo local:

```env
VITE_CONTACT_API_URL=http://localhost:8000
```

## Limpieza del frontend

Eliminar EmailJS solo después de confirmar que el endpoint Laravel funciona.

Eliminar:

```js
import emailjs from "@emailjs/browser";
```

Eliminar credenciales de EmailJS del frontend.

No dejar en el código fuente el service ID, template ID ni public key de EmailJS.

## Toasts

Mantener el comportamiento actual de los toasts.

Éxito:

```txt
Mensaje enviado correctamente
```

Error:

```txt
Error al enviar el mensaje, por favor intente nuevamente
```

No modificar las clases CSS existentes salvo que sea necesario.

## Seguridad

Nunca exponer credenciales SMTP en React.

El frontend solo debe conocer la URL pública de la API.

Todas las credenciales de mail deben vivir en variables de entorno del backend Laravel.
