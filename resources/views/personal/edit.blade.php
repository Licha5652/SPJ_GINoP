@extends('layouts.panel')

@section('page_title', 'Editar Personal - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Editar Personal</h1>
        <div class="home-dashboard-actions"></div>
    </div>

    <div class="personal-form-card">
        <form action="{{ route('personal.update', $personal->id_personal) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('personal._form', ['personal' => $personal])
        </form>
    </div>
@endsection