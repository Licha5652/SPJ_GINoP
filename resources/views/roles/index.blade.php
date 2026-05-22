@extends('layouts.panel')

@section('page_title', 'Roles - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Roles</h1>
        <div class="home-dashboard-actions">
            @can('roles.create')
                <a href="{{ route('roles.create') }}" class="btn btn-primary">
                    Nuevo Rol
                </a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="personal-form-card">
        <form method="GET" action="{{ route('roles.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre..."
                        value="{{ $search }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Limpiar</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Rol</th>
                        <th>Permisos</th>
                        <th>Usuarios</th>
                        <th width="260">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td>{{ $role->permissions->count() }}</td>
                            <td>{{ $role->users_count }}</td>
                            <td>
                                <div class="personal-table-actions">
                                    @can('roles.show')
                                        <a href="{{ route('roles.show', $role->id) }}" class="action-icon" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endcan

                                    @can('roles.edit')
                                        <a href="{{ route('roles.edit', $role->id) }}" class="action-icon" title="Editar">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                    @endcan

                                    @can('roles.destroy')
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                            class="delete-role-form">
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
                            <td colspan="5" class="text-center">No se encontraron roles.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $roles->links() }}
        </div>
    </div>
@endsection
