@extends('layouts.app')

@section('contenido')
    <style>
        body {
            /* Apuntamos a la imagen que estará en la carpeta public/img/fondo.jpg */
            background-image: url('{{ asset('img/img2.jpg') }}');
            background-size: cover;
            /* Para que la imagen cubra toda la pantalla */
            background-position: center;
            /* Centra la imagen */
            background-repeat: no-repeat;
            /* Evita que la imagen se repita */
            background-attachment: fixed;
            /* La imagen se queda fija al hacer scroll */
        }
    </style>

    <h1>hola</h1>
    <a href="{{ route('login') }}" class="btn btn-primary">login</a>
@endsection