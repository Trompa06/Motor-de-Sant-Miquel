@extends('layouts.app')

@section('titulo', 'Iniciar sesion')

@section('content')
    <div class="tarjeta login">
        <h1>Motor de Sant Miquel</h1>

        <form action="{{ route('login.authenticate') }}" method="post">
            @csrf

            <label for="username">Usuario</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" required>
            @error('username')
                <div class="error">{{ $message  }}</div>
            @enderror

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required>
            @error('password')
                <div class="error">{{ $message  }}</div>
            @enderror

            <label class="recordar">
                <input type="checkbox" name="remember" value="1"> Recordarme
            </label>

            <button type="submit">Entrar</button>
        </form>
    </div>
@endsection