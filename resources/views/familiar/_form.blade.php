@php
    $parentescoActual = old('parentesco', $vinculo->parentesco ?? ($familiar->pivot->parentesco ?? ''));
@endphp
<input type="hidden" name="id_personal"
    value="{{ old('id_personal', $personal->id_personal ?? ($familiar->id_personal ?? '')) }}">

<div class="row">
    <div class="col-md-12 mb-3">
        <label class="form-label">Personal asociado</label>
        <input type="text" class="form-control"
            value="{{ $personal->apellido ?? ($familiar->personal->apellido ?? '') }}, {{ $personal->nombre ?? ($familiar->personal->nombre ?? '') }} - DNI: {{ $personal->dni ?? ($familiar->personal->dni ?? '') }}"
            readonly>
    </div>

    <div class="col-md-3 mb-3">
        <label for="dni" class="form-label">DNI *</label>
        <input type="text" name="dni" id="dni" class="form-control @error('dni') is-invalid @enderror"
            value="{{ old('dni', $familiar->dni ?? '') }}" maxlength="10" required>
        @error('dni')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label for="parentesco" class="form-label">Parentesco *</label>
        <select name="parentesco" id="parentesco" class="form-select @error('parentesco') is-invalid @enderror"
            required>
            <option value="">Seleccione una opción</option>
            <option value="Esposo" {{ $parentescoActual == 'Esposo' ? 'selected' : '' }}>
                Esposo</option>
            <option value="Esposa" {{ $parentescoActual == 'Esposa' ? 'selected' : '' }}>
                Esposa</option>
            <option value="Concubino" {{ $parentescoActual == 'Concubino' ? 'selected' : '' }}>
                Concubino</option>
            <option value="Concubina" {{ $parentescoActual == 'Concubina' ? 'selected' : '' }}>
                Concubina</option>
            <option value="Hijo" {{ $parentescoActual == 'Hijo' ? 'selected' : '' }}>
                Hijo</option>
            <option value="Hija" {{ $parentescoActual == 'Hija' ? 'selected' : '' }}>
                Hija</option>
            <option value="Padre" {{ $parentescoActual == 'Padre' ? 'selected' : '' }}>
                Padre</option>
            <option value="Madre" {{ $parentescoActual == 'Madre' ? 'selected' : '' }}>
                Madre</option>
        </select>
        @error('parentesco')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="apellido" class="form-label">Apellido *</label>
        <input type="text" name="apellido" id="apellido"
            class="form-control @error('apellido') is-invalid @enderror"
            value="{{ old('apellido', $familiar->apellido ?? '') }}" maxlength="30" required>
        @error('apellido')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="nombre" class="form-label">Nombre *</label>
        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror"
            value="{{ old('nombre', $familiar->nombre ?? '') }}" maxlength="100" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-primary">
        Guardar
    </button>

    <a href="{{ route('personal.show', $personal->id_personal ?? $familiar->id_personal) }}" class="btn btn-secondary">
        Cancelar
    </a>
</div>
