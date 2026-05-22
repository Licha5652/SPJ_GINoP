@extends('layouts.panel')

@section('page_title', 'Detalle de Usuario - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}?v={{ time() }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Detalle de Usuario</h1>

        <div class="home-dashboard-actions">
            @can('users.edit')
                <a href="{{ route('users.edit', $user->id) }}" class="btn-personal-primary">Editar</a>
            @endcan

            @can('users.change_password')
                <a href="{{ route('users.password.edit', $user->id) }}" class="btn-personal-secondary">Cambiar contraseña</a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="personal-alert personal-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="personal-form-card">
        <div class="personal-form-grid">
            <div class="personal-form-group">
                <label>ID Usuario</label>
                <input type="text" class="personal-form-input" value="{{ $user->id }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>Username</label>
                <input type="text" class="personal-form-input" value="{{ $user->username }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>Estado</label>
                <input type="text" class="personal-form-input" value="{{ $user->activo ? 'Activo' : 'Inactivo' }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>Rol</label>
                <input type="text" class="personal-form-input" value="{{ $user->roles->pluck('name')->implode(', ') }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>ID Personal</label>
                <input type="text" class="personal-form-input" value="{{ $user->id_personal ?? '-' }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>DNI</label>
                <input type="text" class="personal-form-input" value="{{ $user->personal->dni ?? '-' }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>Apellido</label>
                <input type="text" class="personal-form-input" value="{{ $user->personal->apellido ?? '-' }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>Nombre</label>
                <input type="text" class="personal-form-input" value="{{ $user->personal->nombre ?? '-' }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>Teléfono</label>
                <input type="text" class="personal-form-input" value="{{ $user->personal->telefono ?? '-' }}" readonly>
            </div>

            <div class="personal-form-group">
                <label>Correo</label>
                <input type="text" class="personal-form-input" value="{{ $user->personal->correo ?? '-' }}" readonly>
            </div>
        </div>

        <div class="personal-form-actions">
            <a href="{{ route('users.index') }}" class="btn-personal-secondary">Volver</a>
        </div>
    </div>
@endsection