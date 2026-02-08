@extends('layouts.app')

@section('title', 'Dettaglio Appuntamento')
@section('page-title', 'Dettaglio Appuntamento')

@section('content')
<div class="form-card" style="max-width:600px;">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <h6 class="fw-bold mb-0">{{ $appuntamento->servizio }}</h6>
        <span class="badge badge-{{ $appuntamento->stato }} fs-6">{{ ucfirst($appuntamento->stato) }}</span>
    </div>
    <dl class="row" style="font-size:0.9rem;">
        <dt class="col-4 text-muted">Cliente</dt>
        <dd class="col-8">
            <a href="{{ route('clienti.show', $appuntamento->client) }}">{{ $appuntamento->client->nome_completo }}</a>
        </dd>
        <dt class="col-4 text-muted">Data</dt>
        <dd class="col-8">{{ $appuntamento->data->format('d/m/Y') }}</dd>
        <dt class="col-4 text-muted">Orario</dt>
        <dd class="col-8">{{ $appuntamento->ora_inizio }} – {{ $appuntamento->ora_fine }}</dd>
        <dt class="col-4 text-muted">Prezzo</dt>
        <dd class="col-8 fw-semibold">€ {{ number_format($appuntamento->prezzo, 2, ',', '.') }}</dd>
        @if($appuntamento->note)
        <dt class="col-4 text-muted">Note</dt>
        <dd class="col-8">{{ $appuntamento->note }}</dd>
        @endif
    </dl>
    <div class="d-flex gap-2">
        <a href="{{ route('appuntamenti.edit', $appuntamento) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i> Modifica
        </a>
        <a href="{{ route('appuntamenti.index') }}" class="btn btn-outline-secondary btn-sm">Torna alla lista</a>
    </div>
</div>
@endsection
