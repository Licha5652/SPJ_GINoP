@extends('layouts.panel')

@section('page_title', 'Nuevo Usuario - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}?v={{ time() }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Nuevo Usuario</h1>
        <div class="home-dashboard-actions"></div>
    </div>

    <div class="personal-form-card">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            @include('users._form')
        </form>
    </div>
@endsection