@extends('layouts.panel')

@section('page_title', 'Detalle Rol - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Detalle del Rol</h1>
        <div class="home-dashboard-actions">
            @can('roles.edit')
                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning">
                    Editar
                </a>
            @endcan

            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                Volver
            </a>
        </div>
    </div>

    <div class="personal-form-card">
        <div class="row mb-4">
            <div class="col-md-6">
                <label><strong>ID</strong></label>
                <div>{{ $role->id }}</div>
            </div>

            <div class="col-md-6">
                <label><strong>Nombre del rol</strong></label>
                <div>{{ $role->name }}</div>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Permisos asignados</h5>
        <div class="row">
            @forelse($role->permissions as $permission)
                <div class="col-md-4 mb-2">
                    <span class="badge bg-primary">{{ $permission->name }}</span>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Este rol no tiene permisos asignados.</p>
                </div>
            @endforelse
        </div>

        <hr class="my-4">

        <h5 class="mb-3">Usuarios con este rol</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Personal vinculado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($role->users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->username }}</td>
                            <td>
                                @if($user->personal)
                                    {{ $user->personal->apellido ?? '' }} {{ $user->personal->nombre ?? '' }}
                                @else
                                    Sin vincular
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No hay usuarios asociados a este rol.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection