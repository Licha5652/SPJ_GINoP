@extends('adminlte::master')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('/assets/css/custom-login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@stop

@section('body')
<div class="login-custom-wrapper">
    <canvas id="particles-canvas"></canvas>

    <div class="login-custom-card">
        <!-- PANEL IZQUIERDO -->
        <div class="login-left-panel">
            <div class="login-brand-content">
                <img src="{{ asset('assets/img/logo-spj.png') }}" alt="Logo SPJ" class="login-brand-logo">

                <h1 class="login-brand-title">
                    DEPARTAMENTO<br>PERSONAL
                </h1>
            </div>
        </div>

        <!-- PANEL DERECHO -->
        <div class="login-right-panel">
            <div class="login-form-box">
                <h2 class="login-form-title">Iniciar Sesión</h2>

                <form action="{{ route('login') }}" method="post">
                    @csrf

                    <div class="login-input-group">
                        <span class="login-input-icon">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        <input
                            type="text"
                            name="username"
                            class="login-input @error('username') invalid-login-input @enderror"
                            value="{{ old('username') }}"
                            placeholder="Usuario"
                            maxlength="50"
                            minlength="4"
                            required
                            autofocus
                        >
                        @error('username')
                            <div class="login-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="login-input-group">
                        <span class="login-input-icon">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input
                            type="password"
                            name="password"
                            class="login-input @error('password') invalid-login-input @enderror"
                            placeholder="Contraseña"
                            maxlength="50"
                            minlength="4"
                            required
                        >
                        @error('password')
                            <div class="login-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="login-options">
                        <label class="login-remember">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Recordarme</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="login-forgot" href="{{ route('password.request') }}">
                                ¿Olvidó su contraseña?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="login-btn">
                        Ingresar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('adminlte_js')
    <script src="{{ asset('assets/js/particles-login.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/particles-logo.js') }}"></script> --}}
@stop