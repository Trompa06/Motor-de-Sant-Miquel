<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Motor de Sant Miquel @yield('titulo')</title>
        @vite(['resources/css/style.css', 'resources/js/app.js'])
    </head>
    <body>
        @auth
            <header class="cabecera">
                <strong>Motor de Sant Miquel</strong>

                <nav>
                    <a href="{{ route('inicio') }}">Inicio</a>
                </nav>

                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <span>{{ auth()->user()->name }}</span>
                    <button type="submit">Cerrar sesion</button>
                </form>
            </header>
        @endauth

        <main class="contenedor">
            @if (session('success'))
                <div class="alerta-exito">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </body>
</html>