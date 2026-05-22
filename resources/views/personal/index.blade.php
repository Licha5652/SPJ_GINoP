@extends('layouts.panel')

@section('page_title', 'Buscar Personal - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}?v={{ time() }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Buscar Personal</h1>
        <div class="home-dashboard-actions">
            @can('personal.create')
                <a href="{{ route('personal.create') }}" class="btn-personal-primary">
                    Nuevo Personal
                </a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="personal-alert personal-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="personal-alert personal-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="personal-form-card mb-4">
        <form method="GET" action="{{ route('personal.index') }}">
            <div class="personal-form-grid">
                <div class="personal-form-group full-width">
                    <label for="busqueda">Buscar por apellido, nombre o DNI</label>
                    <input type="text" name="busqueda" id="busqueda" class="personal-form-input"
                        value="{{ $busqueda ?? '' }}" placeholder="Ingrese apellido, nombre o DNI">
                </div>
            </div>

            <div class="personal-form-actions">
                <button type="submit" class="btn-personal-primary">Buscar</button>
                <a href="{{ route('personal.index') }}" class="btn-personal-secondary">Limpiar</a>
            </div>
        </form>
    </div>

    @if (($busqueda ?? '') !== '')
        <div class="personal-form-card">
            <div class="personal-table-wrap">
                <table class="personal-table">
                    <thead>
                        <tr>
                            <th>DNI</th>
                            <th>Apellido</th>
                            <th>Nombre</th>
                            <th>Fecha Nac.</th>
                            <th>Teléfono</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($personales as $personal)
                            <tr>
                                <td>{{ $personal->dni }}</td>
                                <td>{{ $personal->apellido }}</td>
                                <td>
                                    {{ explode(' ', $personal->nombre)[0] }}
                                    {{ isset(explode(' ', $personal->nombre)[1]) ? strtoupper(substr(explode(' ', $personal->nombre)[1], 0, 1)) . '.' : '' }}
                                </td>
                                <td>{{ optional($personal->fecha_nac)->format('d/m/Y') }}</td>
                                <td>{{ $personal->telefono }}</td>
                                <td>
                                    <div class="personal-table-actions">
                                        @can('personal.show')
                                            <a href="{{ route('personal.show', $personal->id_personal) }}" class="action-icon"
                                                title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endcan

                                        @can('personal.destroy')
                                            <form action="{{ route('personal.destroy', $personal->id_personal) }}"
                                                method="POST" class="delete-personal-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-icon" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Agente inexistente</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@section('page_js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.delete-personal-form');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '¿Eliminar registro?',
                        text: 'Esta acción realizará la baja del registro seleccionado.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        confirmButtonColor: '#c0392b',
                        cancelButtonColor: '#6c757d'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
