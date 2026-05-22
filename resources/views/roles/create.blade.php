@extends('layouts.panel')

@section('page_title', 'Nuevo Rol - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Nuevo Rol</h1>
        <div class="home-dashboard-actions"></div>
    </div>

    <div class="personal-form-card">
        <form action="{{ route('roles.store') }}" method="POST">
            @include('roles._form')
        </form>
    </div>
@endsection