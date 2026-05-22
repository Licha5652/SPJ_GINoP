@extends('layouts.panel')

@section('page_title', 'Inicio')

@section('topbar')
    
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>PANEL DE CONTROL PRINCIPAL</h1>

        <div class="home-dashboard-actions">
            {{-- <a href="#" class="home-btn home-btn-primary">
                <i class="fas fa-plus"></i>
            </a>

            <a href="#" class="home-btn home-btn-dark">
                <i class="fas fa-search"></i>
            </a> --}}
        </div>
    </div>

    <div class="home-dashboard-grid">
        @can('personal.create')
            <a href="{{ route('personal.create') }}" class="home-action-card">
                <div class="home-action-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="home-action-title">NUEVO PERSONAL</div>
            </a>
        @endcan

        <a href="{{ route('personal.index') }}" class="home-action-card">
            <div class="home-action-icon">
                <i class="fas fa-search"></i>
            </div>
            <div class="home-action-title">BUSCAR PERSONAL</div>
        </a>
    </div>
@endsection

@section('page_css')
    <style>
        .home-profile-menu-wrapper {
            position: relative;
            margin-left: auto;
        }

        .home-profile-menu-btn {
            border: none;
            background: transparent;
            color: #fff;
            font-size: 1.35rem;
            cursor: pointer;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            transition: background 0.2s ease;
        }

        .home-profile-menu-btn:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .home-profile-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 220px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
            padding: 8px;
            display: none;
            z-index: 9999;
        }

        .home-profile-dropdown.show {
            display: block;
        }

        .home-profile-dropdown-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #1f2937;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.92rem;
            transition: background 0.2s ease;
        }

        .home-profile-dropdown-link:hover {
            background: #f3f6fb;
            color: #0d2f5f;
            text-decoration: none;
        }
    </style>
@endsection

@section('page_js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnCloseAlert = document.getElementById('btnCloseAlert');
            const homeProfileMenuToggle = document.getElementById('homeProfileMenuToggle');
            const homeProfileDropdown = document.getElementById('homeProfileDropdown');
            const homeBtnLogout = document.getElementById('homeBtnLogout');
            const logoutForm = document.getElementById('logout-form');

            if (btnCloseAlert) {
                btnCloseAlert.addEventListener('click', function () {
                    const alertBox = this.closest('.home-alert-box');
                    if (alertBox) {
                        alertBox.style.display = 'none';
                    }
                });
            }

            if (homeProfileMenuToggle && homeProfileDropdown) {
                homeProfileMenuToggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    homeProfileDropdown.classList.toggle('show');
                });

                document.addEventListener('click', function (e) {
                    if (!homeProfileDropdown.contains(e.target) && !homeProfileMenuToggle.contains(e.target)) {
                        homeProfileDropdown.classList.remove('show');
                    }
                });
            }

            if (homeBtnLogout && logoutForm) {
                homeBtnLogout.addEventListener('click', function (e) {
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
                            logoutForm.submit();
                        }
                    });
                });
            }
        });
    </script>
@endsection