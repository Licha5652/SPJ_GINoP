@extends('layouts.panel')

@section('page_title', 'Listado de Usuarios - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}?v={{ time() }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Listado de Usuarios</h1>

        <div class="home-dashboard-actions">
            @can('users.create')
                <a href="{{ route('users.create') }}" class="btn-personal-primary">
                    Nuevo Usuario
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
        <form method="GET" action="{{ route('users.index') }}">
            <div class="personal-form-grid">
                <div class="personal-form-group full-width">
                    <label for="busqueda">Buscar usuario</label>
                    <input type="text"
                           name="busqueda"
                           id="busqueda"
                           class="personal-form-input"
                           value="{{ $busqueda ?? '' }}"
                           placeholder="Buscar por username, apellido, nombre, DNI, correo o teléfono">
                </div>
            </div>

            <div class="personal-form-actions">
                <button type="submit" class="btn-personal-primary">Buscar</button>
                <a href="{{ route('users.index') }}" class="btn-personal-secondary">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="personal-form-card">
        <div class="personal-table-wrap">
            <table class="personal-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Personal</th>
                        <th>Estado</th>
                        <th>Rol</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->username }}</td>
                            <td>
                                @if($user->personal)
                                {{ $user->personal->apellido }}, 
                                    {{ explode(' ', $user->personal->nombre)[0] }}
                                    {{ isset(explode(' ', $user->personal->nombre)[1]) ? strtoupper(substr(explode(' ', $user->personal->nombre)[1], 0, 1)) . '.' : '' }}
                                @else
                                    Sin vincular
                                @endif
                            </td>                            
                            <td>
                                @if($user->activo)
                                    Activo
                                @else
                                    Inactivo
                                @endif
                            </td>
                            <td>{{ $user->roles->pluck('name')->implode(', ') ?: 'Sin rol' }}</td>
                            <td>
                                <div class="personal-table-actions">
                                    @can('users.show')
                                        <a href="{{ route('users.show', $user->id) }}" class="action-icon" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endcan

                                    @can('users.edit')
                                        <a href="{{ route('users.edit', $user->id) }}" class="action-icon" title="Editar">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                    @endcan

                                    @can('users.change_password')
                                        <a href="{{ route('users.password.edit', $user->id) }}" class="action-icon" title="Cambiar contraseña">
                                            <i class="fas fa-key"></i>
                                        </a>
                                    @endcan

                                    @can('users.destroy')
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="delete-user-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-icon action-delete" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No se encontraron registros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="personal-pagination">
            {{ $users->links() }}
        </div>
    </div>
@endsection

@section('page_js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.delete-user-form');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: '¿Eliminar usuario?',
                text: 'Se realizará una baja lógica del usuario.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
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