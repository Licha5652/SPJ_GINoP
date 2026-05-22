@extends('layouts.panel')

@section('page_title', 'Editar Usuario - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}?v={{ time() }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Editar Usuario</h1>
        <div class="home-dashboard-actions"></div>
    </div>

    <div class="personal-form-card">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('users._form')
        </form>
    </div>
@endsection