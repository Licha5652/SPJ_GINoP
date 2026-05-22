@csrf

<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-3">
            <label for="name">Nombre del rol <span class="text-danger">*</span></label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $role->name ?? '') }}"
                maxlength="100"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="form-group mt-4">
    <label class="mb-3">Permisos del rol</label>

    <div class="row">
        @forelse($permissions as $permission)
            <div class="col-md-4 mb-2">
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="permissions[]"
                        value="{{ $permission->name }}"
                        id="perm_{{ $permission->id }}"
                        {{ in_array($permission->name, old('permissions', $rolePermissions ?? [])) ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                        {{ $permission->name }}
                    </label>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted mb-0">No hay permisos cargados todavía.</p>
            </div>
        @endforelse
    </div>

    @error('permissions')
        <div class="text-danger small mt-2">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        Guardar
    </button>

    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
        Cancelar
    </a>
</div>