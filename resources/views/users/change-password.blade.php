@extends('layouts.panel')

@section('page_title', 'Cambiar Mi Contraseña - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}?v={{ time() }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Cambiar Mi Contraseña</h1>
        <div class="home-dashboard-actions"></div>
    </div>

    @if(session('success'))
        <div class="personal-alert personal-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="personal-form-card">
        <form action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="personal-form-grid">
                <div class="personal-form-group full-width">
                    <label for="current_password">Contraseña actual *</label>
                    <input type="password" name="current_password" id="current_password" class="personal-form-input">
                    @error('current_password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="personal-form-group">
                    <label for="password">Nueva contraseña *</label>
                    <input type="password" name="password" id="password" class="personal-form-input">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="personal-form-group">
                    <label for="password_confirmation">Confirmar nueva contraseña *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="personal-form-input">
                </div>
            </div>

            <div class="personal-form-actions">
                <button type="submit" class="btn-personal-primary">Actualizar contraseña</button>
                <a href="{{ route('home') }}" class="btn-personal-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection