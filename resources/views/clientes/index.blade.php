<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
</head>
<body>
    <h1>Clientes</h1>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <a href="{{ route('clientes.create') }}">Crear cliente</a>

    @if ($clientes->isEmpty())
        <p>Aún no hay clientes registrados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Identificación</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->identificacion }}</td>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->correo }}</td>
                        <td>
                            <a href="{{ route('clientes.show', $cliente) }}">Ver</a>
                            <a href="{{ route('clientes.edit', $cliente) }}">Editar</a>
                            <form
                                action="{{ route('clientes.destroy', $cliente) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $clientes->links() }}
    @endif
</body>
</html>