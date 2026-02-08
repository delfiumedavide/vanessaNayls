@extends('layouts.app')

@section('title', 'Modifica Cliente')
@section('page-title', 'Modifica — ' . $cliente->nome_completo)

@section('content')
<div class="form-card" style="max-width:600px;">
    <form method="POST" action="{{ route('clienti.update', $cliente) }}">
        @csrf @method('PUT')
        @include('clienti._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Aggiorna
            </button>
            <a href="{{ route('clienti.show', $cliente) }}" class="btn btn-outline-secondary">Annulla</a>
        </div>
    </form>
</div>
@endsection
