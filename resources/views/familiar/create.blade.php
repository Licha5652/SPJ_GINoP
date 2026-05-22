@extends('layouts.panel')

@section('page_title', 'Nuevo Familiar - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Nuevo Familiar</h1>
        <div class="home-dashboard-actions">
            <a href="{{ route('personal.show', $personal->id_personal) }}" class="btn btn-secondary">
                Volver
            </a>
        </div>
    </div>

    <div class="personal-form-card">
        <form action="{{ route('familiar.store') }}" method="POST">
            @csrf
            @include('familiar._form')
        </form>
    </div>
@endsection