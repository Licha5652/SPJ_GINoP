@extends('layouts.app')

@section('title')
    @yield('page_title', 'Panel')
@endsection

@section('css')
    @yield('page_css')
@stop

@section('content')
    <div class="app-shell">

        {{-- SIDEBAR --}}
        <aside class="app-sidebar" id="appSidebar">
            <div class="app-sidebar-top">
                <a href="{{ route('home') }}" class="app-brand-link">
                    <div class="app-brand">
                        <div class="app-brand-icon">
                            <img src="{{ asset('assets/img/ginop-logo-blanco.png') }}" alt="Logo" width="50">
                        </div>
                        <div class="app-brand-text">
                            <div class="app-brand-title">GINoP</div>
                            <div class="app-brand-subtitle">Sistema de Personal</div>
                        </div>
                    </div>
                </a>

                <div class="app-user-card">
                    <div class="app-user-avatar">
                        <i class="fas fa-circle-user"></i>
                    </div>

                    <div class="app-user-info">
                        <div class="app-user-name">
                            @if (auth()->check())
                                @php
                                    $usuario = auth()->user();
                                    $nombreMostrar =
                                        $usuario->personal &&
                                        (!empty($usuario->personal->apellido) || !empty($usuario->personal->nombre))
                                            ? trim(
                                                ($usuario->personal->apellido ?? '') .
                                                    ', ' .
                                                    ($usuario->personal->nombre ?? ''),
                                                ' ,',
                                            )
                                            : $usuario->username;
                                @endphp

                                {{ $nombreMostrar }}
                            @else
                                Usuario
                            @endif
                        </div>

                        <div class="app-user-role">
                            @if (auth()->check() && auth()->user()->roles->count())
                                {{ auth()->user()->roles->pluck('name')->implode(', ') }}
                            @else
                                Sin rol
                            @endif
                        </div>
                    </div>

                    <div class="app-user-actions">
                        <button type="button" class="app-user-menu-toggle" id="appUserMenuToggle" title="Opciones">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>

                        <div class="app-user-dropdown" id="appUserDropdown">
                            <a href="{{ route('profile.password.edit') }}" class="app-user-dropdown-link">
                                <i class="fas fa-key"></i>
                                <span>Cambiar contraseña</span>
                            </a>
                            <a href="#" class="app-user-dropdown-link" id="btnLogout">
                                <i class="fas fa-right-from-bracket"></i>
                                <span>Cerrar sesión</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="app-menu">
                <a href="{{ route('home') }}" class="app-menu-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-house"></i>
                    <span>Inicio</span>
                </a>

                @can('personal.index')
                    <a href="{{ route('personal.index') }}"
                        class="app-menu-link {{ request()->routeIs('personal.*') ? 'active' : '' }}">
                        <i class="fas fa-id-badge"></i>
                        <span>Agentes</span>
                    </a>
                @endcan

                {{-- @can('familiar.index')
                    <a href="{{ route('familiar.index') }}"
                        class="app-menu-link {{ request()->routeIs('familiar.*') ? 'active' : '' }}">
                        <i class="fas fa-people-roof"></i>
                        <span>Familiares</span>
                    </a>
                @endcan --}}

                @role('Administrador')
                    <a href="{{ route('users.index') }}"
                        class="app-menu-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Usuarios</span>
                    </a>
                @endrole

                @can('roles.index')
                    <a href="{{ route('roles.index') }}"
                        class="app-menu-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                        <i class="fas fa-user-tag"></i>
                        <span>Roles</span>
                    </a>
                @endcan

                <a href="{{ route('profile.password.edit') }}"
                    class="app-menu-link {{ request()->routeIs('profile.password.*') ? 'active' : '' }}">
                    <i class="fas fa-key"></i>
                    <span>Mi contraseña</span>
                </a>

                <a href="#" class="app-menu-link">
                    <i class="fas fa-file-signature"></i>
                    <span>Actos Administrativos</span>
                </a>

                <a href="#" class="app-menu-link">
                    <i class="fas fa-user-shield"></i>
                    <span>Seguridad</span>
                </a>

                <a href="#" class="app-menu-link">
                    <i class="fas fa-ranking-star"></i>
                    <span>Escalafonamiento</span>
                </a>
            </nav>

            <div class="app-sidebar-footer">
                {{-- <a href="#" class="app-logout-link" id="btnLogout">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Cerrar sesión</span>
                </a> --}}

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </div>
        </aside>

        {{-- MAIN --}}
        <main class="app-main">
            <header class="app-header">
                <div class="app-header-left">
                    <button type="button" class="app-menu-toggle" id="appMenuToggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="app-header-title">
                        Servicio Penitenciario de Jujuy
                    </div>
                </div>
            </header>

            <div class="home-custom-wrapper">
                <canvas id="particles-canvas"></canvas>

                <div class="home-main-panel">

                    <div class="home-topbar">
                        <div class="home-system-name">
                            @yield('system_name', 'GINoP - GESTIÓN INTEGRAL DEL PERSONAL')
                        </div>

                        @hasSection('topbar')
                            <div class="home-topbar-row">
                                @yield('topbar')
                            </div>
                        @endif
                    </div>

                    <div class="home-dashboard-card">
                        @yield('dashboard_content')
                    </div>

                    <div class="home-footer-bar">
                        Desarrollado por el departamento de informática y estadísticas
                    </div>

                </div>
            </div>
        </main>
    </div>
@stop

@section('js')
    <script src="{{ asset('vendor/custom/js/home-custom.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnLogout = document.getElementById('btnLogout');
            const appMenuToggle = document.getElementById('appMenuToggle');
            const appSidebar = document.getElementById('appSidebar');
            const appUserMenuToggle = document.getElementById('appUserMenuToggle');
            const appUserDropdown = document.getElementById('appUserDropdown');

            if (appMenuToggle && appSidebar) {
                appMenuToggle.addEventListener('click', function() {
                    appSidebar.classList.toggle('sidebar-open');
                });
            }

            if (appUserMenuToggle && appUserDropdown) {
                appUserMenuToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    appUserDropdown.classList.toggle('show');
                });

                document.addEventListener('click', function(e) {
                    if (!appUserDropdown.contains(e.target) && !appUserMenuToggle.contains(e.target)) {
                        appUserDropdown.classList.remove('show');
                    }
                });
            }

            if (btnLogout) {
                btnLogout.addEventListener('click', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '¿Cerrar sesión?',
                        text: 'Se cerrará la sesión actual del sistema.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, cerrar sesión',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('logout-form').submit();
                        }
                    });
                });
            }
        });
    </script>

    @yield('page_js')
@stop
