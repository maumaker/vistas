@extends('layouts.app')

@section('titulo', 'Registro de Usuario')

@section('contenido')
    <h2>Crear una nueva cuenta</h2>

    <div style="margin-bottom: 20px; text-align: center;">
        <img src="{{ asset('img/img2.jpg') }}" alt="Registro de usuario" style="max-width: 100%; height: auto; border-radius: 8px;">
    </div>

    <form action="/usuarios/registro" method="POST">   
        @csrf

        <div>
            <label>Nombre Completo:</label><br>
            <input type="text" name="name" required value="{{ old('name') }}">
            @error('name') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <br>

        <div>
            <label>Correo Electrónico:</label><br>
            <input type="email" name="email" required value="{{ old('email') }}">
            @error('email') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <br>

        <div>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required>
            @error('password') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <br>

        <div>
            <label>Confirmar Contraseña:</label><br>
            <input type="password" name="password_confirmation" required>
        </div>
        <br>

        <button type="submit">Registrarme</button>
    </form>

    <br>
    <p><a href="/login">Volver al Login</a></p>
@endsection