<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Contacto</title></head>
<body style="font-family:sans-serif;padding:20px">
    <h2>Nuevo mensaje de contacto</h2>
    <p><strong>Nombre:</strong> {{ $name }}</p>
    <p><strong>Teléfono:</strong> {{ $phone }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Mensaje:</strong></p>
    <blockquote style="background:#f5f5f5;padding:15px;border-left:4px solid #4f8cff">
        {{ nl2br(e($message)) }}
    </blockquote>
</body>
</html>
