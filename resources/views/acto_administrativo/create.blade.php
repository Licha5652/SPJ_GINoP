@extends('layouts.panel')

@section('page_title', 'Nuevo Acto Administrativo - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Nuevo Acto Administrativo</h1>

        <div class="home-dashboard-actions">
            <a href="{{ route('personal.show', $personal->id_personal) }}" class="btn btn-secondary">
                Volver
            </a>
        </div>
    </div>

    <div class="personal-form-card">
        <form action="{{ route('acto_administrativo.store') }}" method="POST">
            @csrf
            @include('acto_administrativo._form')
        </form>
    </div>
@endsection