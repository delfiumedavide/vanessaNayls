@extends('layouts.app')

@section('title', 'Clienti')
@section('page-title', 'Anagrafica Clienti')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="search" name="cerca" class="form-control form-control-sm" placeholder="Cerca..." value="{{ request('cerca') }}" style="width:220px;">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        @if(request('cerca'))
            <a href="{{ route('clienti.index') }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></a>
        @endif
    </form>
    <a href="{{ route('clienti.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i> Nuovo cliente
    </a>
</div>

<div class="form-card p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Telefono</th>
                    <th>Email</th>
                    <th class="text-center">Appuntamenti</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($clienti as $cliente)
                <tr>
                    <td>
                        <a href="{{ route('clienti.show', $cliente) }}" class="fw-semibold text-decoration-none">
                            {{ $cliente->nome_completo }}
                        </a>
                    </td>
                    <td>{{ $cliente->telefono ?? '—' }}</td>
                    <td class="text-muted">{{ $cliente->email ?? '—' }}</td>
                    <td class="text-center">
                        <span class="badge rounded-pill" style="background:#f8bbd0;color:#880e4f;">
                            {{ $cliente->appointments_count }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('clienti.edit', $cliente) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('clienti.destroy', $cliente) }}" class="d-inline"
                              onsubmit="return confirm('Eliminare il cliente?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Nessun cliente trovato.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $clienti->withQueryString()->links() }}</div>
@endsection
