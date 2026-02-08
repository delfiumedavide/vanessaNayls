@extends('layouts.app')

@section('title', 'Nuovo Cliente')
@section('page-title', 'Nuovo Cliente')

@section('content')
<div class="form-card" style="max-width:600px;">
    <form method="POST" action="{{ route('clienti.store') }}">
        @csrf
        @include('clienti._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Salva
            </button>
            <a href="{{ route('clienti.index') }}" class="btn btn-outline-secondary">Annulla</a>
        </div>
    </form>
</div>
@endsection
