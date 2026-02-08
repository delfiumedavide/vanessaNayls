<div class="row g-3">
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Nome <span class="text-danger">*</span></label>
        <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
               value="{{ old('nome', $cliente->nome ?? '') }}" required maxlength="100">
        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Cognome <span class="text-danger">*</span></label>
        <input type="text" name="cognome" class="form-control @error('cognome') is-invalid @enderror"
               value="{{ old('cognome', $cliente->cognome ?? '') }}" required maxlength="100">
        @error('cognome')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Telefono</label>
        <input type="tel" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $cliente->telefono ?? '') }}" maxlength="20">
        @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $cliente->email ?? '') }}" maxlength="150">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Data di nascita</label>
        <input type="date" name="data_nascita" class="form-control @error('data_nascita') is-invalid @enderror"
               value="{{ old('data_nascita', isset($cliente->data_nascita) ? $cliente->data_nascita->format('Y-m-d') : '') }}">
        @error('data_nascita')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Note</label>
        <textarea name="note" class="form-control" rows="3" maxlength="1000">{{ old('note', $cliente->note ?? '') }}</textarea>
    </div>
</div>
