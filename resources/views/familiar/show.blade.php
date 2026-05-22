@extends('layouts.panel')

@section('page_title', 'Detalle de Familiar - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Detalle de Familiar</h1>

        <div class="home-dashboard-actions">
            <a href="{{ route('personal.show', $personal->id_personal) }}" class="btn btn-secondary">
                Volver
            </a>

            <a href="{{ route('familiar.edit', [$familiar->id_familiar, $personal->id_personal]) }}" class="btn btn-warning">
                Editar
            </a>
        </div>
    </div>

    <div class="personal-form-card">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label"><strong>Personal asociado</strong></label>
                <input type="text" class="form-control"
                    value="{{ $personal->apellido }}, {{ $personal->nombre }} - DNI: {{ $personal->dni }}"
                    readonly>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label"><strong>DNI</strong></label>
                <input type="text" class="form-control" value="{{ $familiar->dni }}" readonly>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label"><strong>Parentesco</strong></label>
                <input type="text" class="form-control" value="{{ $vinculo->parentesco ?? '-' }}" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label"><strong>Apellido</strong></label>
                <input type="text" class="form-control" value="{{ $familiar->apellido }}" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label"><strong>Nombre</strong></label>
                <input type="text" class="form-control" value="{{ $familiar->nombre }}" readonly>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label"><strong>Fecha de nacimiento</strong></label>
                <input type="text" class="form-control"
                    value="{{ optional($familiar->fecha_nac)->format('d/m/Y') ?? '-' }}"
                    readonly>
            </div>
        </div>
    </div>
@endsection