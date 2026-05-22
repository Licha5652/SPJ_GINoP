@extends('layouts.panel')

@section('page_title', 'Nuevo Personal - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Nuevo Personal</h1>
        <div class="home-dashboard-actions"></div>
    </div>

    <div class="personal-form-card">
        <form action="{{ route('personal.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('personal._form')
        </form>
    </div>
@endsection
