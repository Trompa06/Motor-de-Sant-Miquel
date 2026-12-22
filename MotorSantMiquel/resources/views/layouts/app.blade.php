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
                <div class="cabecera-dentro">
                    <a class="marca" href="{{ route('inicio') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="">
                        <span>
                            <span class="marca-nombre">Motor de San Miquel</span>
                            <span class="marca-rol">
                                @can('administrar')
                                    Regaor: administracion
                                @else
                                    Regantes: Corbera
                                @endcan
                            </span>
                        </span>
                    </a>

                    <nav class="menu">
                        @can('administrar')
                            <a href="{{ route('inicio') }}">Panel</a>
                        @else
                            <a href="{{ route('inicio') }}">Mi riego</a>
                        @endcan
                    </nav>

                    <span class="usuario">{{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="salir">Cerrar sesion</button>
                    </form>
                </div>
            </header>
        @endauth

        @yield('content')
    </body>
</html>