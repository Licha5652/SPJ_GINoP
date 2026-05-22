@extends('layouts.panel')

@section('page_title', $title ?? 'Error del sistema - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/error-pages.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>{{ $heading ?? 'Error del sistema' }}</h1>
        <div class="home-dashboard-actions">
            @auth
                <a href="{{ url()->previous() }}" class="error-action-btn secondary">
                    <i class="fas fa-arrow-left"></i>
                </a>

                <a href="{{ route('home') }}" class="error-action-btn primary">
                    <i class="fas fa-home"></i>
                </a>
            @else
                <a href="{{ url('/') }}" class="error-action-btn primary">
                    <i class="fas fa-home"></i>
                </a>
            @endauth
        </div>
    </div>

    <div class="error-page-card">
        <div class="error-page-top">
            <div class="error-code-box">
                <span class="error-code">{{ $code ?? '500' }}</span>
            </div>

            <div class="error-main-info">
                <h2>{{ $title ?? 'Ocurrió un problema' }}</h2>
                <p class="error-message">
                    {{ $message ?? 'Se produjo un inconveniente inesperado en el sistema.' }}
                </p>

                @isset($details)
                    <p class="error-details">{{ $details }}</p>
                @endisset
            </div>
        </div>

        <div class="error-page-divider"></div>

        <div class="error-page-actions">
            @auth
                <a href="{{ route('home') }}" class="error-btn primary">
                    <i class="fas fa-home"></i>
                    Volver al inicio
                </a>

                <a href="{{ url()->previous() }}" class="error-btn secondary">
                    <i class="fas fa-arrow-left"></i>
                    Regresar
                </a>
            @else
                <a href="{{ url('/') }}" class="error-btn primary">
                    <i class="fas fa-home"></i>
                    Ir al sitio principal
                </a>

                {{-- <a href="{{ route('login') }}" class="error-btn secondary">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar sesión
                </a> --}}
            @endauth
        </div>
    </div>
@endsection