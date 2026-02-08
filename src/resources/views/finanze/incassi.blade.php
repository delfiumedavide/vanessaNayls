@extends('layouts.app')

@section('title', 'Incassi')
@section('page-title', 'Incassi')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        {{-- Filtro mese --}}
        <form class="d-flex gap-2 mb-3" method="GET">
            <input type="month" name="mese" class="form-control form-control-sm"
                   value="{{ request('mese', now()->format('Y-m')) }}" style="width:160px;">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-filter"></i></button>
        </form>

        <div class="form-card p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Descrizione</th>
                            <th>Metodo</th>
                            <th>Importo</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incassi as $i)
                        <tr>
                            <td>{{ $i->data->format('d/m/Y') }}</td>
                            <td>
                                {{ $i->descrizione }}
                                @if($i->appointment)
                                <small class="text-muted d-block">{{ $i->appointment->client->nome_completo }}</small>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark">{{ ucfirst($i->metodo_pagamento) }}</span></td>
                            <td class="fw-semibold text-success">€ {{ number_format($i->importo, 2, ',', '.') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('finanze.incassi.destroy', $i) }}" class="d-inline"
                                      onsubmit="return confirm('Eliminare?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Nessun incasso registrato.</td></tr>
                        @endforelse
                    </tbody>
                    @if($incassi->isNotEmpty())
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="3" class="text-end fw-semibold">Totale mese:</td>
                            <td class="fw-bold text-success">€ {{ number_format($totale, 2, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
        <div class="mt-2">{{ $incassi->withQueryString()->links() }}</div>
    </div>

    <div class="col-lg-4">
        <div class="form-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-success"></i>Nuovo incasso</h6>
            <form method="POST" action="{{ route('finanze.incassi.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Descrizione <span class="text-danger">*</span></label>
                    <input type="text" name="descrizione" class="form-control form-control-sm @error('descrizione') is-invalid @enderror"
                           value="{{ old('descrizione') }}" required maxlength="255">
                    @error('descrizione')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Importo (€) <span class="text-danger">*</span></label>
                    <input type="number" name="importo" class="form-control form-control-sm @error('importo') is-invalid @enderror"
                           value="{{ old('importo') }}" required min="0.01" step="0.01">
                    @error('importo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Data <span class="text-danger">*</span></label>
                    <input type="date" name="data" class="form-control form-control-sm"
                           value="{{ old('data', now()->format('Y-m-d')) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Metodo pagamento</label>
                    <select name="metodo_pagamento" class="form-select form-select-sm">
                        <option value="contanti">Contanti</option>
                        <option value="carta">Carta</option>
                        <option value="bonifico">Bonifico</option>
                        <option value="altro">Altro</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success btn-sm w-100">
                    <i class="bi bi-check-lg me-1"></i> Registra
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
