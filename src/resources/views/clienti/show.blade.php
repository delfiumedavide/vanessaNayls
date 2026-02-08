@extends('layouts.app')

@section('title', $cliente->nome_completo)
@section('page-title', $cliente->nome_completo)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="form-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h6 class="fw-bold mb-0">Dati cliente</h6>
                <a href="{{ route('clienti.edit', $cliente) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pencil"></i>
                </a>
            </div>
            <dl class="row mb-0" style="font-size:0.9rem;">
                <dt class="col-5 text-muted">Telefono</dt>
                <dd class="col-7">{{ $cliente->telefono ?? '—' }}</dd>
                <dt class="col-5 text-muted">Email</dt>
                <dd class="col-7">{{ $cliente->email ?? '—' }}</dd>
                <dt class="col-5 text-muted">Nato/a il</dt>
                <dd class="col-7">{{ $cliente->data_nascita ? $cliente->data_nascita->format('d/m/Y') : '—' }}</dd>
                <dt class="col-5 text-muted">Cliente dal</dt>
                <dd class="col-7">{{ $cliente->created_at->format('d/m/Y') }}</dd>
            </dl>
            @if($cliente->note)
            <hr>
            <p class="text-muted small mb-0">{{ $cliente->note }}</p>
            @endif
        </div>
    </div>

    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold mb-0">Storico appuntamenti</h6>
            <a href="{{ route('appuntamenti.create', ['client_id' => $cliente->id]) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-calendar-plus me-1"></i> Nuovo
            </a>
        </div>
        <div class="form-card p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Ora</th>
                            <th>Servizio</th>
                            <th>Prezzo</th>
                            <th>Stato</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appuntamenti as $app)
                        <tr>
                            <td>{{ $app->data->format('d/m/Y') }}</td>
                            <td>{{ $app->ora_inizio }}</td>
                            <td>{{ $app->servizio }}</td>
                            <td>€ {{ number_format($app->prezzo, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-{{ $app->stato }}">{{ ucfirst($app->stato) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Nessun appuntamento.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-2">{{ $appuntamenti->links() }}</div>
    </div>
</div>
@endsection
