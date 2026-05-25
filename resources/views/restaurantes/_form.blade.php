@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nombre <span class="text-danger">*</span></label>
        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $restaurante->nombre ?? '') }}" maxlength="100" required>
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $restaurante->telefono ?? '') }}" maxlength="20">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Dirección <span class="text-danger">*</span></label>
        <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror"
               value="{{ old('direccion', $restaurante->direccion ?? '') }}" maxlength="200" required>
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3">{{ old('descripcion', $restaurante->descripcion ?? '') }}</textarea>
        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 form-check ms-2">
        <input type="hidden" name="activo" value="0">
        <input type="checkbox" id="activo" name="activo" value="1" class="form-check-input"
               {{ old('activo', $restaurante->activo ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="activo">Activo</label>
    </div>
</div>
<hr>
<button class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
<a href="{{ route('restaurantes.index') }}" class="btn btn-secondary">Cancelar</a>
