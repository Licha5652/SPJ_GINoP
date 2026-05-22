<div class="personal-form-grid">
    <div class="personal-form-group full-width">
        <label for="id_personal">Personal vinculado</label>
        <select name="id_personal" id="id_personal" class="personal-form-input">
            <option value="">Seleccione un personal</option>
            @foreach($personals as $personal)
                <option value="{{ $personal->id_personal }}"
                    {{ old('id_personal', $user->id_personal ?? '') == $personal->id_personal ? 'selected' : '' }}>
                    {{ $personal->apellido }}, {{ $personal->nombre }} - DNI: {{ $personal->dni }}
                </option>
            @endforeach
        </select>
        @error('id_personal')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="username">Nombre de usuario *</label>
        <input type="text"
               name="username"
               id="username"
               class="personal-form-input"
               value="{{ old('username', $user->username ?? '') }}">
        @error('username')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="personal-form-group">
        <label for="activo">Estado *</label>
        <select name="activo" id="activo" class="personal-form-input">
            <option value="1" {{ old('activo', $user->activo ?? 1) == 1 ? 'selected' : '' }}>Activo</option>
            <option value="0" {{ old('activo', $user->activo ?? 1) == 0 ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('activo')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="personal-form-group full-width">
        <label for="rol">Rol *</label>
        <select name="rol" id="rol" class="personal-form-input">
            <option value="">Seleccione un rol</option>
            @foreach($roles as $rol)
                <option value="{{ $rol->name }}"
                    {{ old('rol', isset($user) ? optional($user->roles->first())->name : '') == $rol->name ? 'selected' : '' }}>
                    {{ $rol->name }}
                </option>
            @endforeach
        </select>
        @error('rol')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    @if(!isset($user))
        <div class="personal-form-group">
            <label for="password">Contraseña *</label>
            <input type="password" name="password" id="password" class="personal-form-input">
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="personal-form-group">
            <label for="password_confirmation">Confirmar contraseña *</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="personal-form-input">
        </div>
    @endif
</div>

<div class="personal-form-actions">
    <button type="submit" class="btn-personal-primary">
        {{ isset($user) ? 'Actualizar' : 'Guardar' }}
    </button>
    <a href="{{ route('users.index') }}" class="btn-personal-secondary">Cancelar</a>
</div>