@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('content')
    <div class="acceso">
        <main>
            <img class="logo" src="{{ asset('images/logo.png') }}" alt="Motor de San Miquel">
            <h1>Acceso de regantes</h1>

            <form action="{{ route('login.authenticate') }}" method="post">
                @csrf

                <label for="username">Usuario
                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="usuario" autocomplete="username" required>
                </label>
                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="password">Contraseña
                    <input type="password" id="password" name="password" placeholder="contraseña" autocomplete="current-password" required>
                </label>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

                <button type="submit" class="boton">Iniciar sesion</button>
            </form>
        </main>

        <footer>Comunidad de Regantes Motor de San Miquel Corbera</footer>
    </div>
@endsection