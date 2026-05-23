@extends('layouts.app')

@section('titulo', 'Detalles del Servicio')

@section('contenido')
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="card-title text-primary mb-0">
                <i class="material-icons align-middle me-2">visibility</i>Detalles del Servicio
            </h3>
            <a href="{{ route('servicios.index') }}" class="btn btn-secondary rounded-pill d-flex align-items-center">
                <i class="material-icons me-1">arrow_back</i> Volver
            </a>
        </div>

        <div class="mb-3">
            <h5 class="text-muted mb-1">Nombre</h5>
            <p class="fs-5">{{ $servicio->nombre }}</p>
        </div>

        <div class="mb-3">
            <h5 class="text-muted mb-1">Descripción</h5>
            <p>{{ $servicio->descripcion ?: 'Sin descripción' }}</p>
        </div>

        <div class="mb-4">
            <h5 class="text-muted mb-1">Precio</h5>
            <p class="fs-5 text-success">${{ number_format($servicio->precio, 2) }}</p>
        </div>

        <div class="d-flex gap-2 border-top pt-3">
            <a href="{{ route('servicios.edit', $servicio->id) }}" class="btn btn-warning text-white rounded-pill d-flex align-items-center">
                <i class="material-icons me-1">edit</i> Editar
            </a>
            <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este servicio?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger text-white rounded-pill d-flex align-items-center">
                    <i class="material-icons me-1">delete</i> Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
