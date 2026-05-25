@csrf
@php
    $selectedIng = old('ingredientes', isset($platillo) ? $platillo->ingredientes->pluck('id')->toArray() : []);
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Restaurante <span class="text-danger">*</span></label>
        <select name="restaurante_id" class="form-select @error('restaurante_id') is-invalid @enderror" required>
            <option value="">— Selecciona —</option>
            @foreach($restaurantes as $r)
                <option value="{{ $r->id }}" {{ old('restaurante_id', $platillo->restaurante_id ?? '') == $r->id ? 'selected' : '' }}>{{ $r->nombre }}</option>
            @endforeach
        </select>
        @error('restaurante_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Categoría <span class="text-danger">*</span></label>
        <select name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
            <option value="">— Selecciona —</option>
            @foreach($categorias as $c)
                <option value="{{ $c->id }}" {{ old('categoria_id', $platillo->categoria_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->nombre }}</option>
            @endforeach
        </select>
        @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label">Nombre <span class="text-danger">*</span></label>
        <input type="text" name="nombre" maxlength="120" class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $platillo->nombre ?? '') }}" required>
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Precio <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" step="0.01" min="0" name="precio" class="form-control @error('precio') is-invalid @enderror"
                   value="{{ old('precio', $platillo->precio ?? '') }}" required>
            @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3">{{ old('descripcion', $platillo->descripcion ?? '') }}</textarea>
        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Ingredientes</label>
        <div class="row">
        @foreach($ingredientes as $ing)
            <div class="col-md-3 col-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="ingredientes[]" value="{{ $ing->id }}"
                           id="ing{{ $ing->id }}" {{ in_array($ing->id, $selectedIng) ? 'checked' : '' }}>
                    <label class="form-check-label" for="ing{{ $ing->id }}">{{ $ing->nombre }}</label>
                </div>
            </div>
        @endforeach
        </div>
    </div>
    <div class="col-12 form-check ms-2">
        <input type="hidden" name="disponible" value="0">
        <input type="checkbox" id="disp" name="disponible" value="1" class="form-check-input"
               {{ old('disponible', $platillo->disponible ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="disp">Disponible</label>
    </div>
</div>
<hr>
<button class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
<a href="{{ route('platillos.index') }}" class="btn btn-secondary">Cancelar</a>
