@extends('layouts.app')

@section('titulo', 'Crear Servicio')

@section('contenido')
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        <h3 class="card-title text-primary mb-4">
            <i class="material-icons align-middle me-2">add_circle</i>Crear Nuevo Servicio
        </h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('servicios.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Servicio</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="precio" class="form-label">Precio</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" value="{{ old('precio') }}" required>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill d-flex align-items-center">
                    <i class="material-icons me-1">save</i> Guardar
                </button>
                <a href="{{ route('servicios.index') }}" class="btn btn-secondary rounded-pill d-flex align-items-center">
                    <i class="material-icons me-1">cancel</i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
