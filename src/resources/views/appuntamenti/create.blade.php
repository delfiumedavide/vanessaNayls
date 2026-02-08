@extends('layouts.app')

@section('title', 'Nuovo Appuntamento')
@section('page-title', 'Nuovo Appuntamento')

@section('content')
<div class="form-card" style="max-width:700px;">
    <form method="POST" action="{{ route('appuntamenti.store') }}">
        @csrf
        @include('appuntamenti._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Salva
            </button>
            <a href="{{ route('appuntamenti.index') }}" class="btn btn-outline-secondary">Annulla</a>
        </div>
    </form>
</div>
@endsection
