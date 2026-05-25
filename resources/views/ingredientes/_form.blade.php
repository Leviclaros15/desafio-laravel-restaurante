@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Nombre <span class="text-danger">*</span></label>
        <input type="text" name="nombre" maxlength="80" class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $ingrediente->nombre ?? '') }}" required>
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Unidad de medida <span class="text-danger">*</span></label>
        <input type="text" name="unidad_medida" maxlength="20" class="form-control @error('unidad_medida') is-invalid @enderror"
               value="{{ old('unidad_medida', $ingrediente->unidad_medida ?? 'unidad') }}" required>
        @error('unidad_medida') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<hr>
<button class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
<a href="{{ route('ingredientes.index') }}" class="btn btn-secondary">Cancelar</a>
