<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Nuevo mensaje de contacto</title>
</head>
<body>
    <h1>Nuevo mensaje de contacto</h1>

    <p><strong>Nombre:</strong> {{ $name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Fecha y hora:</strong> {{ $sentAt }}</p>

    <h2>Mensaje</h2>
    <p>{!! nl2br(e($messageText)) !!}</p>
</body>
</html>
