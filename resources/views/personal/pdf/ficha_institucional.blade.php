<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ficha Institucional del Agente</title>
    <link rel="stylesheet" href="{{ asset('vendor/custom/css/ficha-pdf.css') }}?v={{ time() }}">
</head>

<body>

    <div class="print-actions no-print">
        <button onclick="window.print()" class="btn-print">Imprimir / Guardar PDF</button>
        <button onclick="window.close()" class="btn-close">Cerrar</button>
    </div>

    <div class="page">

        {{-- ENCABEZADO INSTITUCIONAL --}}
        <header class="pdf-header">
            <div class="pdf-header-left">
                {{-- Si tenés logo --}}
                {{-- <img src="{{ public_path('vendor/custom/img/logo-spj.png') }}" alt="Logo" class="logo"> --}}
                <div class="logo-placeholder">LOGO</div>
            </div>

            <div class="pdf-header-center">
                <h1>SERVICIO PENITENCIARIO DE JUJUY</h1>
                <h2>GESTIÓN INTEGRAL DEL PERSONAL</h2>
                <h3>FICHA INSTITUCIONAL DEL AGENTE</h3>
            </div>

            <div class="pdf-header-right">
                <div class="codigo-box">
                    {{-- <span>RF asociado</span> --}}
                    <strong>ID-{{ $personal->id_personal }}</strong>
                </div>
            </div>
        </header>

        <section class="meta-bar">
            <div><strong>Fecha de emisión:</strong> {{ now()->format('d/m/Y H:i') }}</div>
            {{-- <div><strong>ID Agente:</strong> {{ $personal->id_personal }}</div> --}}
        </section>

        {{-- BLOQUE PRINCIPAL --}}
        <section class="section-card">
            <div class="section-title">1. INFORMACIÓN PERSONAL</div>

            <div class="info-grid">
                <div class="photo-box">
                    @if ($personal->foto)
                        <img src="{{ asset('storage/' . $personal->foto) }}" alt="Foto del agente">
                    @else
                        <div class="photo-placeholder">SIN FOTO</div>
                    @endif
                </div>

                <div class="data-box">
                    <table class="data-table">
                        <tr>
                            <th>Apellido y Nombre</th>
                            <td>{{ $personal->apellido }}, {{ $personal->nombre }}</td>
                        </tr>
                        <tr>
                            <th>DNI</th>
                            <td>{{ $personal->dni ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Fecha de Nacimiento</th>
                            <td>{{ optional($personal->fecha_nac)->format('d/m/Y') ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Estado Civil</th>
                            <td>{{ $personal->estado_civil ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Domicilio</th>
                            <td>{{ $personal->domicilio ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Teléfono</th>
                            <td>{{ $personal->telefono ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Correo</th>
                            <td>{{ $personal->correo ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Grupo Sanguíneo</th>
                            <td>{{ $personal->grupo_san ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Profesión</th>
                            <td>{{ $personal->profesion ?: '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </section>

        {{-- SITUACIÓN DE REVISTA --}}
        <section class="section-card">
            <div class="section-title">2. SITUACIÓN DE REVISTA</div>

            <table class="data-table">
                <tr>
                    <th>Situación</th>
                    <td>ACTIVO</td>
                </tr>
                <tr>
                    <th>Antigüedad en la institución</th>
                    <td>-</td>
                </tr>
                <tr>
                    <th>Antigüedad en el grado</th>
                    <td>-</td>
                </tr>
            </table>
        </section>

        {{-- GRUPO FAMILIAR --}}
        <section class="section-card">
            <div class="section-title">3. GRUPO FAMILIAR</div>

            <table class="family-table">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>Parentesco</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($personal->familiares as $familiar)
                        <tr>
                            <td>{{ $familiar->dni ?: '-' }}</td>
                            <td>{{ $familiar->apellido ?: '-' }}</td>
                            <td>{{ $familiar->nombre ?: '-' }}</td>
                            <td>{{ $familiar->pivot->parentesco ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-cell">No hay familiares registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        {{-- PIE --}}
        <footer class="pdf-footer">
            <div class="firma-box">
                <div class="firma-linea"></div>
                <span>Firma y sello</span>
            </div>

            <div class="footer-text">
                Documento institucional generado por el sistema de gestión de personal.
            </div>
        </footer>

    </div>

    <script src="{{ asset('vendor/custom/js/ficha-pdf.js') }}?v={{ time() }}"></script>
</body>

</html>
