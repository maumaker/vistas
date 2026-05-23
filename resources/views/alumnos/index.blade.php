@extends('layouts.app')

@section('titulo', 'Gestión de Alumnos')

@section('contenido')
    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="material-icons align-middle me-2">people</i>Lista de Alumnos</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Este es un ejemplo de cómo una nueva vista se carga dentro del <code>@yield('contenido')</code> del layout principal.</p>
                
                <table class="table table-hover mt-4">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Carrera</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Juan Pérez</td>
                            <td>Ingeniería en Sistemas</td>
                            <td><span class="badge bg-success">Activo</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>María García</td>
                            <td>Gestión Empresarial</td>
                            <td><span class="badge bg-warning text-dark">Pendiente</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
