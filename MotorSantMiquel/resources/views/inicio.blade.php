@extends('layouts.app')

@section('titulo', 'Inicio')

@section('content')
    <div class="tarjeta">
        <h1>Hola, {{ auth()->user()->name }}</h1>

        @can('administrar')
            <p>Has entrado como <strong>regaor</strong></p>
        @else
            <p>Has entrado como <strong>agricultor</strong>.</p>
        @endcan
    </div>
@endsection