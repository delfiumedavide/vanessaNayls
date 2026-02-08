@extends('layouts.app')

@section('title', 'Utili')
@section('page-title', 'Riepilogo Utili')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <form class="d-flex gap-2" method="GET">
        <select name="anno" class="form-select form-select-sm" style="width:110px;">
            @foreach($anni as $a)
            <option value="{{ $a }}" {{ $anno == $a ? 'selected' : '' }}>{{ $a }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card" style="border-left-color:#388e3c;">
            <div class="label">Incassi anno {{ $anno }}</div>
            <div class="value" style="color:#388e3c;">€ {{ number_format($totaleIncassi, 2, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card" style="border-left-color:#d32f2f;">
            <div class="label">Uscite anno {{ $anno }}</div>
            <div class="value" style="color:#d32f2f;">€ {{ number_format($totaleUscite, 2, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card" style="border-left-color:{{ $totaleUtile >= 0 ? '#c2185b' : '#d32f2f' }};">
            <div class="label">Utile netto anno {{ $anno }}</div>
            <div class="value">€ {{ number_format($totaleUtile, 2, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="form-card p-0">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Mese</th>
                    <th class="text-end">Incassi</th>
                    <th class="text-end">Uscite</th>
                    <th class="text-end">Utile</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datiMensili as $d)
                @php
                    $mesiNomi = ['','Gennaio','Febbraio','Marzo','Aprile','Maggio','Giugno',
                                 'Luglio','Agosto','Settembre','Ottobre','Novembre','Dicembre'];
                @endphp
                <tr>
                    <td>{{ $mesiNomi[$d['mese']] }}</td>
                    <td class="text-end text-success">€ {{ number_format($d['incassi'], 2, ',', '.') }}</td>
                    <td class="text-end text-danger">€ {{ number_format($d['uscite'], 2, ',', '.') }}</td>
                    <td class="text-end fw-semibold {{ $d['utile'] >= 0 ? 'text-success' : 'text-danger' }}">
                        € {{ number_format($d['utile'], 2, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td>Totale {{ $anno }}</td>
                    <td class="text-end text-success">€ {{ number_format($totaleIncassi, 2, ',', '.') }}</td>
                    <td class="text-end text-danger">€ {{ number_format($totaleUscite, 2, ',', '.') }}</td>
                    <td class="text-end {{ $totaleUtile >= 0 ? 'text-success' : 'text-danger' }}">
                        € {{ number_format($totaleUtile, 2, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
