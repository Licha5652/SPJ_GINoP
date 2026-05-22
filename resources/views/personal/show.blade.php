@extends('layouts.panel')

@section('page_title', 'Detalle de Personal - GINoP')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/forms-custom.css') }}?v={{ time() }}">
@endsection

@section('dashboard_content')
    <div class="home-dashboard-header">
        <h1>Detalle de Personal</h1>

        <div class="home-dashboard-actions">
            <a href="{{ route('personal.index') }}" class="btn-personal-secondary pl-4">
                Volver
            </a>
            {{-- @can('personal.edit')
                <a href="{{ route('personal.edit', $personal->id_personal) }}" class="btn-personal-warning">
                    Editar Datos Personales
                </a>
            @endcan --}}
            <a href="{{ route('personal.ficha_pdf', $personal->id_personal) }}" class="btn-personal-warning" target="_blank">
                Generar Ficha PDF
            </a>

        </div>
    </div>

    {{-- PESTAÑAS SUPERIORES --}}
    <div class="personal-tabs-card">
        <ul class="nav nav-tabs personal-top-tabs" id="personalTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="agente-tab" data-bs-toggle="tab" data-bs-target="#agente" type="button"
                    role="tab" aria-controls="agente" aria-selected="true">
                    Agente
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="actos-tab" data-bs-toggle="tab" data-bs-target="#actos" type="button"
                    role="tab" aria-controls="actos" aria-selected="false">
                    Actos Adm.
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="sanciones-tab" data-bs-toggle="tab" data-bs-target="#sanciones" type="button"
                    role="tab" aria-controls="sanciones" aria-selected="false">
                    Sanciones
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="licencias-tab" data-bs-toggle="tab" data-bs-target="#licencias" type="button"
                    role="tab" aria-controls="licencias" aria-selected="false">
                    Licencias
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="sumarios-tab" data-bs-toggle="tab" data-bs-target="#sumarios" type="button"
                    role="tab" aria-controls="sumarios" aria-selected="false">
                    Sumarios
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="calif-tab" data-bs-toggle="tab" data-bs-target="#calif" type="button"
                    role="tab" aria-controls="calif" aria-selected="false">
                    Calif. Anual
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content personal-tab-content" id="personalTabsContent">
        {{-- TAB AGENTE --}}
        <div class="tab-pane fade show active" id="agente" role="tabpanel" aria-labelledby="agente-tab">

            {{-- CARDS PRINCIPALES --}}
            <div class="personal-detail-layout">
                <div class="personal-detail-card" id="personalDetailCard">
                    <div class="personal-detail-card-header d-flex justify-content-between align-items-center">
                        <span>INFORMACIÓN PERSONAL</span>

                        <div class="d-flex align-items-center gap-2">

                            <!-- Toggle info -->
                            <button type="button" class="action-icon" id="togglePersonalInfoBtn"
                                title="Mostrar más información" aria-label="Mostrar más información">
                                <i class="fas fa-plus" id="togglePersonalInfoIcon"></i>
                            </button>

                            @can('personal.edit')
                                <a href="{{ route('personal.edit', $personal->id_personal) }}" class="action-icon"
                                    title="Editar">
                                    <i class="fas fa-pen"></i>
                                </a>
                            @endcan

                            @can('personal.destroy')
                                <form action="{{ route('personal.destroy', $personal->id_personal) }}" method="POST"
                                    class="delete-personal-form m-0">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-icon action-delete" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endcan

                        </div>
                    </div>

                    <div class="personal-detail-card-body personal-info-main">
                        <div class="personal-photo-section">
                            @if ($personal->foto)
                                <img src="{{ asset('storage/' . $personal->foto) }}" alt="Foto del personal"
                                    class="personal-detail-photo">
                            @else
                                <div class="personal-detail-photo personal-detail-photo-placeholder">
                                    Sin foto
                                </div>
                            @endif
                        </div>


                        <div class="personal-data-section">
                            <h3 class="personal-fullname">
                                {{ $personal->apellido }}, {{ $personal->nombre }}
                            </h3>

                            <div class="personal-data-list">
                                {{-- <div class="personal-data-row personal-data-extra">
                                    <span class="personal-data-label">ID:</span>
                                    <span class="personal-data-value">{{ $personal->id_personal }}</span>
                                </div> --}}

                                <div class="personal-data-row">
                                    <span class="personal-data-label">DNI:</span>
                                    <span class="personal-data-value">{{ $personal->dni }}</span>
                                </div>

                                <div class="personal-data-row">
                                    <span class="personal-data-label">Fecha de Nacimiento:</span>
                                    <span
                                        class="personal-data-value">{{ optional($personal->fecha_nac)->format('d/m/Y') ?: '-' }}</span>
                                </div>

                                <div class="personal-data-row personal-data-extra">
                                    <span class="personal-data-label">Estado Civil:</span>
                                    <span class="personal-data-value">{{ $personal->estado_civil ?: '-' }}</span>
                                </div>

                                <div class="personal-data-row">
                                    <span class="personal-data-label">Domicilio:</span>
                                    <span class="personal-data-value">{{ $personal->domicilio ?: '-' }}</span>
                                </div>

                                <div class="personal-data-row">
                                    <span class="personal-data-label">Teléfono:</span>
                                    <span class="personal-data-value">{{ $personal->telefono ?: '-' }}</span>
                                </div>

                                <div class="personal-data-row personal-data-extra">
                                    <span class="personal-data-label">Correo:</span>
                                    <span class="personal-data-value">{{ $personal->correo ?: '-' }}</span>
                                </div>

                                <div class="personal-data-row">
                                    <span class="personal-data-label">Grupo Sanguíneo:</span>
                                    <span class="personal-data-value">{{ $personal->grupo_san ?: '-' }}</span>
                                </div>

                                <div class="personal-data-row">
                                    <span class="personal-data-label">Profesión:</span>
                                    <span class="personal-data-value">{{ $personal->profesion ?: '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="personal-detail-card">
                    <div class="personal-detail-card-header">
                        SITUACION DE REVISTA
                    </div>

                    <div class="personal-detail-card-body">
                        <div class="personal-data-list">
                            <div class="personal-data-row">
                                <span class="personal-data-label">Grado:</span>
                                <span class="personal-data-value">{{ $personal->gradoActual->grado->grado ?? '-' }}</span>
                            </div>
                            <div class="personal-data-row">
                                <span class="personal-data-label">Situación:</span>
                                <span class="personal-data-value">ACTIVO</span>
                            </div>

                            <div class="personal-data-row">
                                <span class="personal-data-label">Antigüedad en la institución:</span>
                                <span class="personal-data-value">-</span>
                            </div>

                            <div class="personal-data-row">
                                <span class="personal-data-label">Antigüedad en el grado:</span>
                                <span class="personal-data-value">-</span>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD INFERIOR EXTRA --}}
            <div class="personal-detail-card personal-detail-card-full">
                <div class="personal-form-card mt-4">
                    <div class="home-dashboard-header" style="margin-bottom: 20px;">
                        <h2 style="margin: 0; font-size: 1.3rem;">Grupo Familiar</h2>

                        <div class="home-dashboard-actions">
                            <a href="{{ route('familiar.create', $personal->id_personal) }}" class="btn btn-primary">
                                + Agregar Familiar
                            </a>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover personal-table">
                            <thead>
                                <tr>
                                    <th>DNI</th>
                                    <th>Apellido</th>
                                    <th>Nombre</th>
                                    <th>Parentesco</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($personal->familiares as $familiar)
                                    <tr>
                                        <td>{{ $familiar->dni }}</td>
                                        <td>{{ $familiar->apellido }}</td>
                                        <td>{{ $familiar->nombre }}</td>
                                        <td>{{ $familiar->pivot->parentesco ?? '-' }}</td>
                                        <td>
                                            <div class="personal-table-actions">
                                                @can('familiar.show')
                                                    <a href="{{ route('familiar.show', [$familiar->id_familiar, $personal->id_personal]) }}"
                                                        class="action-icon" title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endcan

                                                @can('familiar.edit')
                                                    <a href="{{ route('familiar.edit', [$familiar->id_familiar, $personal->id_personal]) }}"
                                                        class="action-icon" title="Editar">
                                                        <i class="fas fa-pen"></i>
                                                    </a>
                                                @endcan

                                                @can('familiar.destroy')
                                                    <form
                                                        action="{{ route('familiar.destroy', [$familiar->id_familiar, $personal->id_personal]) }}"
                                                        method="POST" class="delete-familiar-form">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="action-icon action-delete"
                                                            title="Eliminar">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No hay familiares registrados para este personal.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB ACTOS ADMIN --}}
        <div class="tab-pane fade" id="actos" role="tabpanel" aria-labelledby="actos-tab">
            {{-- <div class="personal-detail-card personal-detail-card-full mt-3"> --}}
            {{-- <div class="personal-detail-card-header">ACTOS ADMINISTRATIVOS</div>
                <div class="personal-detail-card-body"> --}}
            @include('acto_administrativo.index')
            {{-- </div> --}}
            {{-- </div> --}}
        </div>

        {{-- TAB SANCIONES --}}
        <div class="tab-pane fade" id="sanciones" role="tabpanel" aria-labelledby="sanciones-tab">
            <div class="personal-detail-card personal-detail-card-full mt-3">
                <div class="personal-detail-card-header">SANCIONES</div>
                <div class="personal-detail-card-body">
                    <p class="personal-empty-text mb-0">Próximamente vas a mostrar aquí las sanciones del agente.</p>
                </div>
            </div>
        </div>

        {{-- TAB LICENCIAS --}}
        <div class="tab-pane fade" id="licencias" role="tabpanel" aria-labelledby="licencias-tab">
            <div class="personal-detail-card personal-detail-card-full mt-3">
                <div class="personal-detail-card-header">LICENCIAS</div>
                <div class="personal-detail-card-body">
                    <p class="personal-empty-text mb-0">Próximamente vas a mostrar aquí las licencias del agente.</p>
                </div>
            </div>
        </div>

        {{-- TAB SUMARIOS --}}
        <div class="tab-pane fade" id="sumarios" role="tabpanel" aria-labelledby="sumarios-tab">
            <div class="personal-detail-card personal-detail-card-full mt-3">
                <div class="personal-detail-card-header">SUMARIOS</div>
                <div class="personal-detail-card-body">
                    <p class="personal-empty-text mb-0">Próximamente vas a mostrar aquí los sumarios del agente.</p>
                </div>
            </div>
        </div>

        {{-- TAB CALIFICACIÓN ANUAL --}}
        <div class="tab-pane fade" id="calif" role="tabpanel" aria-labelledby="calif-tab">
            <div class="personal-detail-card personal-detail-card-full mt-3">
                <div class="personal-detail-card-header">CALIFICACIÓN ANUAL</div>
                <div class="personal-detail-card-body">
                    <p class="personal-empty-text mb-0">Próximamente vas a mostrar aquí la calificación anual del agente.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page_js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.delete-familiar-form');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '¿Eliminar familiar?',
                        text: 'Esta acción realizará la baja del familiar seleccionado.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        confirmButtonColor: '#c0392b',
                        cancelButtonColor: '#6c757d'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const deleteForms = document.querySelectorAll('.delete-familiar-form');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '¿Eliminar familiar?',
                        text: 'Esta acción dará de baja al familiar seleccionado.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        confirmButtonColor: '#c0392b',
                        cancelButtonColor: '#6c757d',
                        background: '#ffffff',
                        customClass: {
                            popup: 'swal-custom-popup',
                            title: 'swal-custom-title',
                            confirmButton: 'swal-btn-confirm',
                            cancelButton: 'swal-btn-cancel'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('togglePersonalInfoBtn');
            const toggleIcon = document.getElementById('togglePersonalInfoIcon');
            const card = document.getElementById('personalDetailCard');

            toggleBtn.addEventListener('click', function() {
                card.classList.toggle('expanded');

                const expanded = card.classList.contains('expanded');

                if (expanded) {
                    toggleIcon.classList.remove('fa-plus');
                    toggleIcon.classList.add('fa-minus');
                    toggleBtn.setAttribute('title', 'Ocultar más información');
                    toggleBtn.setAttribute('aria-label', 'Ocultar más información');
                } else {
                    toggleIcon.classList.remove('fa-minus');
                    toggleIcon.classList.add('fa-plus');
                    toggleBtn.setAttribute('title', 'Mostrar más información');
                    toggleBtn.setAttribute('aria-label', 'Mostrar más información');
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.delete-personal-form');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '¿Eliminar registro?',
                        text: 'Esta acción realizará la baja del registro seleccionado.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        confirmButtonColor: '#c0392b',
                        cancelButtonColor: '#6c757d'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const numeroInput = document.getElementById('buscarActoNumero');
            const fechaInput = document.getElementById('buscarActoFecha');
            const tipoSelect = document.getElementById('filtrarActoTipo');
            const objetoSelect = document.getElementById('filtrarActoObjeto');
            const filas = document.querySelectorAll('#tablaActosAdministrativos tbody tr');

            function filtrarActos() {
                const numero = numeroInput ? numeroInput.value.toLowerCase() : '';
                const fecha = fechaInput ? fechaInput.value : '';
                const tipo = tipoSelect ? tipoSelect.value : '';
                const objeto = objetoSelect ? objetoSelect.value : '';

                filas.forEach(fila => {
                    if (fila.classList.contains('sin-actos')) {
                        return;
                    }

                    const tdNumero = fila.querySelector('[data-numero]');
                    const tdFecha = fila.querySelector('[data-fecha]');
                    const tdTipo = fila.querySelector('[data-tipo]');
                    const tdObjeto = fila.querySelector('[data-objeto]');

                    const coincideNumero = !numero || tdNumero.dataset.numero.toLowerCase().includes(
                        numero);
                    const coincideFecha = !fecha || tdFecha.dataset.fecha === fecha;
                    const coincideTipo = !tipo || tdTipo.dataset.tipo === tipo;
                    const coincideObjeto = !objeto || tdObjeto.dataset.objeto === objeto;

                    fila.style.display = coincideNumero && coincideFecha && coincideTipo && coincideObjeto ?
                        '' : 'none';
                });
            }

            [numeroInput, fechaInput, tipoSelect, objetoSelect].forEach(elemento => {
                if (elemento) {
                    elemento.addEventListener('input', filtrarActos);
                    elemento.addEventListener('change', filtrarActos);
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.delete-acto-form');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '¿Dar de baja acto administrativo?',
                        text: 'El acto no será eliminado físicamente. Se conservará su trazabilidad.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, dar de baja',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        confirmButtonColor: '#c0392b',
                        cancelButtonColor: '#6c757d'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
