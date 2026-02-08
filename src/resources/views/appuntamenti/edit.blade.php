@extends('layouts.app')

@section('title', 'Modifica Appuntamento')
@section('page-title', 'Modifica Appuntamento')

@section('content')
<div class="form-card" style="max-width:700px;">
    <form method="POST" action="{{ route('appuntamenti.update', $appuntamento) }}">
        @csrf @method('PUT')
        @include('appuntamenti._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Aggiorna
            </button>
            <a href="{{ route('appuntamenti.index') }}" class="btn btn-outline-secondary">Annulla</a>
        </div>
    </form>
</div>
@endsection
