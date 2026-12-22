@extends('layouts.app')

@section('titulo', 'Inicio')

@section('content')
    <main class="contenido">
        @can('administrar')
            <h1>Panel del regaor</h1>
        @else
            <h1>Mi riego</h1>
        @endcan

        @if (session('success'))
            <p class="aviso-exito">{{ session('success') }}</p>
        @endif

        <div class="tarjeta">Hola, {{ auth()->user()->name }}.</div>
    </main>
@endsection