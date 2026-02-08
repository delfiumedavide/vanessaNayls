@extends('layouts.app')

@section('title', 'Appuntamenti')
@section('page-title', 'Appuntamenti')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <input type="month" name="mese" class="form-control form-control-sm"
               value="{{ request('mese', now()->format('Y-m')) }}" style="width:160px;">
        <select name="stato" class="form-select form-select-sm" style="width:140px;">
            <option value="">Tutti gli stati</option>
            <option value="confermato" {{ request('stato') == 'confermato' ? 'selected' : '' }}>Confermato</option>
            <option value="completato" {{ request('stato') == 'completato' ? 'selected' : '' }}>Completato</option>
            <option value="annullato"  {{ request('stato') == 'annullato'  ? 'selected' : '' }}>Annullato</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-filter"></i></button>
    </form>
    <a href="{{ route('appuntamenti.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-calendar-plus me-1"></i> Nuovo
    </a>
</div>

<div class="form-card p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Orario</th>
                    <th>Cliente</th>
                    <th>Servizio</th>
                    <th>Prezzo</th>
                    <th>Stato</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($appuntamenti as $app)
                <tr>
                    <td>{{ $app->data->format('d/m/Y') }}</td>
                    <td class="text-muted">{{ $app->ora_inizio }} – {{ $app->ora_fine }}</td>
                    <td>
                        <a href="{{ route('clienti.show', $app->client) }}" class="text-decoration-none">
                            {{ $app->client->nome_completo }}
                        </a>
                    </td>
                    <td>{{ $app->servizio }}</td>
                    <td>€ {{ number_format($app->prezzo, 2, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-{{ $app->stato }}">{{ ucfirst($app->stato) }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('appuntamenti.edit', $app) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('appuntamenti.destroy', $app) }}" class="d-inline"
                              onsubmit="return confirm('Eliminare l\'appuntamento?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Nessun appuntamento trovato.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $appuntamenti->withQueryString()->links() }}</div>
@endsection
