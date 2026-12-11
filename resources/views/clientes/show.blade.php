<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del cliente</title>
</head>
<body>
    <h1>Detalle del cliente</h1>

    <dl>
        <dt>Identificación</dt>
        <dd>{{ $cliente->identificacion }}</dd>

        <dt>Nombre</dt>
        <dd>{{ $cliente->nombre }}</dd>

        <dt>Correo</dt>
        <dd>{{ $cliente->correo }}</dd>
    </dl>

    <a href="{{ route('clientes.edit', $cliente) }}">Editar cliente</a>
    <a href="{{ route('clientes.index') }}">Volver a la lista</a>
</body>
</html>