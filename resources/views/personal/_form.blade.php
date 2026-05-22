<div class="personal-form-grid">

    <div class="personal-form-group">
        <label for="dni">DNI *</label>
        <input type="text" name="dni" id="dni"
            class="personal-form-input @error('dni') is-invalid @enderror"
            value="{{ old('dni', $personal->dni ?? '') }}"
            maxlength="10"
            required>
        @error('dni')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="apellido">Apellido *</label>
        <input type="text" name="apellido" id="apellido"
            class="personal-form-input @error('apellido') is-invalid @enderror"
            value="{{ old('apellido', $personal->apellido ?? '') }}"
            maxlength="30"
            required>
        @error('apellido')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="nombre">Nombre *</label>
        <input type="text" name="nombre" id="nombre"
            class="personal-form-input @error('nombre') is-invalid @enderror"
            value="{{ old('nombre', $personal->nombre ?? '') }}"
            maxlength="100"
            required>
        @error('nombre')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="fecha_nac">Fecha de Nacimiento *</label>
        <input type="date" name="fecha_nac" id="fecha_nac"
            class="personal-form-input @error('fecha_nac') is-invalid @enderror"
            value="{{ old('fecha_nac', isset($personal->fecha_nac) ? $personal->fecha_nac->format('Y-m-d') : '') }}"
            required>
        @error('fecha_nac')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group full-width">
        <label for="domicilio">Domicilio *</label>
        <input type="text" name="domicilio" id="domicilio"
            class="personal-form-input @error('domicilio') is-invalid @enderror"
            value="{{ old('domicilio', $personal->domicilio ?? '') }}"
            maxlength="200"
            required>
        @error('domicilio')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="estado_civil">Estado Civil</label>
        <input type="text" name="estado_civil" id="estado_civil"
            class="personal-form-input @error('estado_civil') is-invalid @enderror"
            value="{{ old('estado_civil', $personal->estado_civil ?? '') }}"
            maxlength="30">
        @error('estado_civil')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="grupo_san">Grupo Sanguíneo</label>
        <input type="text" name="grupo_san" id="grupo_san"
            class="personal-form-input @error('grupo_san') is-invalid @enderror"
            value="{{ old('grupo_san', $personal->grupo_san ?? '') }}"
            maxlength="10">
        @error('grupo_san')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="profesion">Profesión</label>
        <input type="text" name="profesion" id="profesion"
            class="personal-form-input @error('profesion') is-invalid @enderror"
            value="{{ old('profesion', $personal->profesion ?? '') }}"
            maxlength="30">
        @error('profesion')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="telefono">Teléfono</label>
        <input type="text" name="telefono" id="telefono"
            class="personal-form-input @error('telefono') is-invalid @enderror"
            value="{{ old('telefono', $personal->telefono ?? '') }}"
            maxlength="30">
        @error('telefono')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="correo">Correo</label>
        <input type="email" name="correo" id="correo"
            class="personal-form-input @error('correo') is-invalid @enderror"
            value="{{ old('correo', $personal->correo ?? '') }}"
            maxlength="100">
        @error('correo')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="foto">Foto</label>
        <input type="file" name="foto" id="foto"
            class="personal-form-input @error('foto') is-invalid @enderror"
            accept=".jpg,.jpeg,.png,.webp">
        @error('foto')
            <div class="personal-form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="personal-form-actions">
    <button type="submit" class="btn-personal-primary">Guardar</button>
    <a href="{{ route('home') }}" class="btn-personal-secondary">Cancelar</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dni = document.getElementById('dni');
    const telefono = document.getElementById('telefono');
    const apellido = document.getElementById('apellido');
    const nombre = document.getElementById('nombre');

    if (dni) {
        dni.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    }

    if (telefono) {
        telefono.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+\-\s]/g, '').slice(0, 30);
        });
    }

    function soloTexto(input) {
        if (!input) return;
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '');
        });
    }

    soloTexto(apellido);
    soloTexto(nombre);
});
</script>