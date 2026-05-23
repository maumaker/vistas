@extends('layouts.app')

@section('titulo', 'Servicios')

@section('contenido')
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="card-title text-primary mb-0">
                <i class="material-icons align-middle me-2">assignment</i>Lista de Servicios
            </h3>
            <a href="{{ route('servicios.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center">
                <i class="material-icons me-1">add_circle</i> Nuevo Servicio
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Precio</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($servicios as $servicio)
                        <tr>
                            <td>{{ $servicio->id }}</td>
                            <td>{{ $servicio->nombre }}</td>
                            <td>{{ $servicio->descripcion }}</td>
                            <td>${{ number_format($servicio->precio, 2) }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('servicios.show', $servicio->id) }}" class="btn btn-sm btn-info text-white rounded-pill d-flex align-items-center" title="Ver">
                                        <i class="material-icons" style="font-size: 18px;">visibility</i>
                                    </a>
                                    <a href="{{ route('servicios.edit', $servicio->id) }}" class="btn btn-sm btn-warning text-white rounded-pill d-flex align-items-center" title="Editar">
                                        <i class="material-icons" style="font-size: 18px;">edit</i>
                                    </a>
                                    <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este servicio?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger text-white rounded-pill d-flex align-items-center" title="Borrar">
                                            <i class="material-icons" style="font-size: 18px;">delete</i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="material-icons d-block mb-3" style="font-size: 64px; color: #ccc;">inbox</i>
                                <h5 class="fw-normal">No hay servicios registrados.</h5>
                                <p>Comienza agregando un nuevo servicio a la lista.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </div>
</div>
@endsection
