@php
    $gradoActual = optional($personal->escalafonamientos->where('eliminado', false)->sortByDesc('fecha_vigencia_desde')->first())->grado->grado ?? '-';
@endphp

<div class="personal-detail-card personal-detail-card-full mt-3">
    <div class="personal-form-card">

        <div class="home-dashboard-header" style="margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 1.3rem;">Actos Administrativos</h2>

            <div class="home-dashboard-actions">
                <a href="{{ route('acto_administrativo.create', $personal->id_personal) }}" class="btn btn-primary">
                    + Agregar Acto
                </a>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 mb-2">
                <strong>Agente:</strong><br>
                {{ $personal->apellido }}, {{ $personal->nombre }}
            </div>

            <div class="col-md-2 mb-2">
                <strong>Credencial:</strong><br>
                {{ $personal->revista->credencial ?? '-' }}
            </div>

            <div class="col-md-2 mb-2">
                <strong>DNI:</strong><br>
                {{ $personal->dni }}
            </div>

            <div class="col-md-3 mb-2">
                <strong>Grado Actual:</strong><br>
                {{ $gradoActual }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 mb-2">
                <input type="text" id="buscarActoNumero" class="form-control" placeholder="Buscar por número">
            </div>

            <div class="col-md-3 mb-2">
                <input type="date" id="buscarActoFecha" class="form-control">
            </div>

            <div class="col-md-3 mb-2">
                <select id="filtrarActoTipo" class="form-select">
                    <option value="">Todos los tipos</option>
                    <option value="Resolución">Resolución</option>
                    <option value="Disposición">Disposición</option>
                    <option value="Orden">Orden</option>
                    <option value="Decreto">Decreto</option>
                    <option value="Memorándum">Memorándum</option>
                    <option value="Nota">Nota</option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <select id="filtrarActoObjeto" class="form-select">
                    <option value="">Todos los objetos</option>
                    <option value="PROMOCION">PROMOCIÓN</option>
                    <option value="FELICITACIONES">FELICITACIONES</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover personal-table" id="tablaActosAdministrativos">
                <thead>
                    <tr>
                        <th>Fecha de Carga</th>
                        <th>Tipo</th>
                        <th>Número</th>
                        <th>Objeto</th>
                        <th>Detalle</th>
                        <th>Grado</th>
                        <th>Fecha Vigencia</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($personal->actosAdministrativos as $acto)
                        <tr>
                            <td data-fecha="{{ optional($acto->fecha_instrumento)->format('Y-m-d') }}">
                                {{ optional($acto->fecha_instrumento)->format('d/m/Y') ?? '-' }}
                            </td>

                            <td data-tipo="{{ $acto->tipoActoAdministrativo->tipo_acto_administrativo ?? '-' }}">
                                {{ $acto->tipoActoAdministrativo->tipo_acto_administrativo ?? '-' }}
                            </td>

                            <td data-numero="{{ $acto->numero_instrumento }}">
                                {{ $acto->numero_instrumento }}
                            </td>

                            <td data-objeto="{{ $acto->motivo_instrumento }}">
                                {{ $acto->motivo_instrumento }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($acto->observacion, 60) ?? '-' }}
                            </td>

                            <td>
                                {{ $acto->detallePromocion->grado->grado ?? '-' }}
                            </td>

                            <td>
                                {{ optional($acto->detallePromocion->fecha_vigencia ?? null)->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="personal-table-actions">
                                    <a href="{{ route('acto_administrativo.edit', [$acto->id_acto_administrativo, $personal->id_personal]) }}"
                                        class="action-icon" title="Editar">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('acto_administrativo.destroy', [$acto->id_acto_administrativo, $personal->id_personal]) }}"
                                        method="POST" class="delete-acto-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-icon action-delete" title="Dar de baja">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="sin-actos">
                            <td colspan="8" class="text-center">
                                No hay actos administrativos registrados para este personal.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>