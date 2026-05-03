@extends('layouts.app')

@section('titulo', 'Panel de Control')

@section('contenido')
    <h2>¡Bienvenido al sistema!</h2>
    
    <p>Hola, <strong>{{ Auth::user()->name }}</strong>.</p>
    <p>Tu correo registrado es: {{ Auth::user()->email }}</p>

    <hr>

    <form action="/logout" method="POST">
        @csrf
        <button type="submit" style="background-color: red; color: white;">
            Cerrar Sesión
        </button>
    </form>
@endsection