<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cliente</title>
</head>
<body>
    <h1>Crear cliente</h1>

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf
        <div>
            <label for="identificacion">Identificación</label>
            <input
                type="text"
                id="identificacion"
                name="identificacion"
                value="{{ old('identificacion') }}"
                required
            >
            @error('identificacion')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nombre">Nombre</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                value="{{ old('nombre') }}"
                required
            >
            @error('nombre')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="correo">Correo</label>
            <input
                type="email"
                id="correo"
                name="correo"
                value="{{ old('correo') }}"
                required
            >
            @error('correo')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Guardar cliente</button>
    </form>

    <a href="{{ route('clientes.index') }}">Volver a la lista</a>
</body>
</html>