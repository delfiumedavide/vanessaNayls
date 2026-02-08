@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="label"><i class="bi bi-people me-1"></i> Clienti totali</div>
            <div class="value">{{ $totale_clienti }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card" style="border-left-color:#1976d2;">
            <div class="label"><i class="bi bi-calendar-check me-1"></i> Appuntamenti oggi</div>
            <div class="value" style="color:#1976d2;">{{ $appuntamenti_oggi }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card" style="border-left-color:#388e3c;">
            <div class="label"><i class="bi bi-arrow-down-circle me-1"></i> Incassi mese</div>
            <div class="value" style="color:#388e3c;">€ {{ number_format($incassi_mese, 2, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card" style="border-left-color:{{ $utili_mese >= 0 ? '#388e3c' : '#d32f2f' }};">
            <div class="label"><i class="bi bi-graph-up me-1"></i> Utile mese</div>
            <div class="value" style="color:{{ $utili_mese >= 0 ? '#388e3c' : '#d32f2f' }};">
                € {{ number_format($utili_mese, 2, ',', '.') }}
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="form-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-calendar3 me-2 text-primary"></i>Prossimi appuntamenti</h6>
            @if($prossimi_appuntamenti->isEmpty())
                <p class="text-muted text-center py-3">Nessun appuntamento in programma.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Ora</th>
                                <th>Cliente</th>
                                <th>Servizio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prossimi_appuntamenti as $app)
                            <tr>
                                <td>{{ $app->data->format('d/m/Y') }}</td>
                                <td>{{ $app->ora_inizio }}</td>
                                <td>
                                    <a href="{{ route('clienti.show', $app->client) }}" class="text-decoration-none">
                                        {{ $app->client->nome_completo }}
                                    </a>
                                </td>
                                <td class="text-muted">{{ $app->servizio }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="form-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2 text-warning"></i>Azioni rapide</h6>
            <div class="d-grid gap-2">
                <a href="{{ route('clienti.create') }}" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-person-plus me-2"></i> Nuovo cliente
                </a>
                <a href="{{ route('appuntamenti.create') }}" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-calendar-plus me-2"></i> Nuovo appuntamento
                </a>
                <a href="{{ route('finanze.incassi') }}" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-plus-circle me-2"></i> Registra incasso
                </a>
                <a href="{{ route('finanze.uscite') }}" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-dash-circle me-2"></i> Registra uscita
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
