@extends('layouts.app')

@section('titulo', 'Login')

@section('contenido')
    <h1>Acceso al Sistema</h1>
    
    <form action="{{ route('login') }}" method="POST">
        @csrf 
        <div>
            <label>Correo:</label><br>
            <input type="email" name="email" required>
        </div>
        <br>
        <div>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required>
        </div>
        <br>
        <button type="submit">Entrar</button>
    </form>
    <br><br>
<p>¿No tienes cuenta? <a href="/usuarios/registro">Regístrate aquí</a></p>
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            {{ $errors->first('email') }}
        </div>
    @endif
@endsection