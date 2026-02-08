<div class="row g-3">
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Cliente <span class="text-danger">*</span></label>
        <select name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
            <option value="">Seleziona cliente...</option>
            @foreach($clienti as $c)
            <option value="{{ $c->id }}" {{ old('client_id', $appuntamento->client_id ?? $clienteSelezionato) == $c->id ? 'selected' : '' }}>
                {{ $c->nome_completo }}
            </option>
            @endforeach
        </select>
        @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Servizio <span class="text-danger">*</span></label>
        <input type="text" name="servizio" class="form-control @error('servizio') is-invalid @enderror"
               value="{{ old('servizio', $appuntamento->servizio ?? '') }}" required maxlength="200"
               placeholder="Es. Manicure gel, Ricostruzione...">
        @error('servizio')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-4">
        <label class="form-label fw-semibold">Data <span class="text-danger">*</span></label>
        <input type="date" name="data" class="form-control @error('data') is-invalid @enderror"
               value="{{ old('data', isset($appuntamento->data) ? $appuntamento->data->format('Y-m-d') : '') }}" required>
        @error('data')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-4">
        <label class="form-label fw-semibold">Ora inizio <span class="text-danger">*</span></label>
        <input type="time" name="ora_inizio" class="form-control @error('ora_inizio') is-invalid @enderror"
               value="{{ old('ora_inizio', $appuntamento->ora_inizio ?? '') }}" required>
        @error('ora_inizio')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-4">
        <label class="form-label fw-semibold">Ora fine <span class="text-danger">*</span></label>
        <input type="time" name="ora_fine" class="form-control @error('ora_fine') is-invalid @enderror"
               value="{{ old('ora_fine', $appuntamento->ora_fine ?? '') }}" required>
        @error('ora_fine')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Prezzo (€) <span class="text-danger">*</span></label>
        <input type="number" name="prezzo" class="form-control @error('prezzo') is-invalid @enderror"
               value="{{ old('prezzo', $appuntamento->prezzo ?? '0') }}" required min="0" step="0.01">
        @error('prezzo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold">Stato</label>
        <select name="stato" class="form-select @error('stato') is-invalid @enderror">
            <option value="confermato" {{ old('stato', $appuntamento->stato ?? 'confermato') == 'confermato' ? 'selected' : '' }}>Confermato</option>
            <option value="completato" {{ old('stato', $appuntamento->stato ?? '') == 'completato' ? 'selected' : '' }}>Completato</option>
            <option value="annullato"  {{ old('stato', $appuntamento->stato ?? '') == 'annullato'  ? 'selected' : '' }}>Annullato</option>
        </select>
        @error('stato')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Note</label>
        <textarea name="note" class="form-control" rows="2" maxlength="1000">{{ old('note', $appuntamento->note ?? '') }}</textarea>
    </div>
</div>
