<input type="hidden" name="id_personal" value="{{ old('id_personal', $personal->id_personal) }}">

@php
    $gradoActual =
        optional($personal->escalafonamientos->where('eliminado', false)->sortByDesc('fecha_vigencia_desde')->first())
            ->grado->grado ?? '-';
    $motivoActual = old('motivo_instrumento', $acto->motivo_instrumento ?? '');
    $detallePromocion = $acto->detallePromocion ?? null;
@endphp

<div class="row">
    <div class="col-md-12 mb-3">
        <div class="alert alert-light border mb-0">
            <strong>Agente:</strong> {{ $personal->apellido }}, {{ $personal->nombre }}
            &nbsp; | &nbsp;
            <strong>Credencial:</strong> {{ $personal->revista->credencial ?? '-' }}
            &nbsp; | &nbsp;
            <strong>DNI:</strong> {{ $personal->dni }}
            &nbsp; | &nbsp;
            <strong>Grado Actual:</strong> {{ $gradoActual }}
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <label for="id_tipo_acto_administrativo" class="form-label">Tipo de Acto Administrativo *</label>

        <select name="id_tipo_acto_administrativo" id="id_tipo_acto_administrativo"
            class="form-select @error('id_tipo_acto_administrativo') is-invalid @enderror" required>

            <option value="">Seleccione una opción</option>

            @foreach ($tiposActos as $tipo)
                <option value="{{ $tipo->id_tipo_acto_administrativo }}"
                    {{ old('id_tipo_acto_administrativo', $acto->id_tipo_acto_administrativo ?? '') == $tipo->id_tipo_acto_administrativo ? 'selected' : '' }}>
                    {{ $tipo->tipo_acto_administrativo }}
                </option>
            @endforeach
        </select>

        @error('id_tipo_acto_administrativo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="numero_instrumento" class="form-label">Número / Expediente *</label>
        <input type="text" name="numero_instrumento" id="numero_instrumento"
            class="form-control @error('numero_instrumento') is-invalid @enderror"
            value="{{ old('numero_instrumento', $acto->numero_instrumento ?? '') }}" maxlength="30" required>

        @error('numero_instrumento')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="fecha_instrumento" class="form-label">Fecha de Carga *</label>
        <input type="date" name="fecha_instrumento" id="fecha_instrumento"
            class="form-control @error('fecha_instrumento') is-invalid @enderror"
            value="{{ old('fecha_instrumento', isset($acto->fecha_instrumento) ? $acto->fecha_instrumento->format('Y-m-d') : date('Y-m-d')) }}"
            required>

        @error('fecha_instrumento')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="motivo_instrumento" class="form-label">Objeto *</label>
        <select name="motivo_instrumento" id="motivo_instrumento"
            class="form-select @error('motivo_instrumento') is-invalid @enderror" required>
            <option value="">Seleccione una opción</option>

            <option value="PROMOCION" {{ $motivoActual == 'PROMOCION' ? 'selected' : '' }}>
                PROMOCIÓN
            </option>

            <option value="FELICITACIONES" {{ $motivoActual == 'FELICITACIONES' ? 'selected' : '' }}>
                FELICITACIONES
            </option>
        </select>

        @error('motivo_instrumento')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3 promocion-campo">
        <label for="id_grado" class="form-label">Grado</label>
        <select name="id_grado" id="id_grado" class="form-select @error('id_grado') is-invalid @enderror">
            <option value="">Seleccione una opción</option>

            @foreach ($grados as $grado)
                <option value="{{ $grado->id_grado }}"
                    {{ old('id_grado', $detallePromocion->id_grado ?? '') == $grado->id_grado ? 'selected' : '' }}>
                    {{ $grado->grado }}
                </option>
            @endforeach
        </select>

        @error('id_grado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3 promocion-campo">
        <label for="fecha_vigencia" class="form-label">Fecha de Vigencia</label>
        <input type="date" name="fecha_vigencia" id="fecha_vigencia"
            class="form-control @error('fecha_vigencia') is-invalid @enderror"
            value="{{ old('fecha_vigencia', isset($detallePromocion->fecha_vigencia) ? $detallePromocion->fecha_vigencia->format('Y-m-d') : '') }}">

        @error('fecha_vigencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label for="observacion" class="form-label">Detalle / Artículos Resolutivos</label>
        <textarea name="observacion" id="observacion" rows="6"
            class="form-control @error('observacion') is-invalid @enderror">{{ old('observacion', $acto->observacion ?? '') }}</textarea>

        @error('observacion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-primary">
        Guardar
    </button>

    <a href="{{ route('personal.show', $personal->id_personal) }}" class="btn btn-secondary">
        Cancelar
    </a>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const motivo = document.getElementById('motivo_instrumento');
        const camposPromocion = document.querySelectorAll('.promocion-campo');
        const grado = document.getElementById('id_grado');
        const fechaVigencia = document.getElementById('fecha_vigencia');

        function togglePromocion() {
            const mostrar = motivo.value === 'PROMOCION';

            camposPromocion.forEach(campo => {
                campo.style.display = mostrar ? 'block' : 'none';
            });

            if (mostrar) {
                grado.setAttribute('required', 'required');
                fechaVigencia.setAttribute('required', 'required');
            } else {
                grado.removeAttribute('required');
                fechaVigencia.removeAttribute('required');
                grado.value = '';
                fechaVigencia.value = '';
            }
        }

        motivo.addEventListener('change', togglePromocion);
        togglePromocion();
    });
</script>
