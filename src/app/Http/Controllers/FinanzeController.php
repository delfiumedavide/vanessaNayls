<?php

namespace App\Http\Controllers;

use App\Models\Incasso;
use App\Models\Uscita;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class FinanzeController extends Controller
{
    public function incassi(Request $request): View
    {
        $query = Incasso::with('appointment.client');

        $this->applicaFiltroData($query, $request);

        $incassi = $query->orderByDesc('data')->paginate(20);
        $totale = $query->sum('importo');

        return view('finanze.incassi', compact('incassi', 'totale'));
    }

    public function storeIncasso(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'descrizione'      => ['required', 'string', 'max:255'],
            'importo'          => ['required', 'numeric', 'min:0.01'],
            'data'             => ['required', 'date'],
            'metodo_pagamento' => ['required', 'in:contanti,carta,bonifico,altro'],
            'note'             => ['nullable', 'string', 'max:1000'],
        ]);

        Incasso::create($validated);

        return redirect()->route('finanze.incassi')->with('success', 'Incasso registrato.');
    }

    public function destroyIncasso(Incasso $incasso): RedirectResponse
    {
        $incasso->delete();

        return redirect()->route('finanze.incassi')->with('success', 'Incasso eliminato.');
    }

    public function uscite(Request $request): View
    {
        $query = Uscita::query();

        $this->applicaFiltroData($query, $request);

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->input('categoria'));
        }

        $uscite = $query->orderByDesc('data')->paginate(20);
        $totale = $query->sum('importo');

        return view('finanze.uscite', compact('uscite', 'totale'));
    }

    public function storeUscita(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'descrizione' => ['required', 'string', 'max:255'],
            'importo'     => ['required', 'numeric', 'min:0.01'],
            'data'        => ['required', 'date'],
            'categoria'   => ['required', 'in:materiali,attrezzature,affitto,utenze,altro'],
            'note'        => ['nullable', 'string', 'max:1000'],
        ]);

        Uscita::create($validated);

        return redirect()->route('finanze.uscite')->with('success', 'Uscita registrata.');
    }

    public function destroyUscita(Uscita $uscita): RedirectResponse
    {
        $uscita->delete();

        return redirect()->route('finanze.uscite')->with('success', 'Uscita eliminata.');
    }

    public function utili(Request $request): View
    {
        $anno = $request->input('anno', Carbon::now()->year);

        $datiMensili = [];

        for ($mese = 1; $mese <= 12; $mese++) {
            $incassiMese = Incasso::whereYear('data', $anno)->whereMonth('data', $mese)->sum('importo');
            $usciteMese  = Uscita::whereYear('data', $anno)->whereMonth('data', $mese)->sum('importo');

            $datiMensili[] = [
                'mese'    => $mese,
                'incassi' => $incassiMese,
                'uscite'  => $usciteMese,
                'utile'   => $incassiMese - $usciteMese,
            ];
        }

        $totaleIncassi = array_sum(array_column($datiMensili, 'incassi'));
        $totaleUscite  = array_sum(array_column($datiMensili, 'uscite'));
        $totaleUtile   = $totaleIncassi - $totaleUscite;

        $anni = range(Carbon::now()->year, Carbon::now()->year - 3);

        return view('finanze.utili', compact('datiMensili', 'totaleIncassi', 'totaleUscite', 'totaleUtile', 'anno', 'anni'));
    }

    private function applicaFiltroData($query, Request $request): void
    {
        if ($request->filled('mese')) {
            [$anno, $mese] = explode('-', $request->input('mese'));
            $query->whereYear('data', $anno)->whereMonth('data', $mese);
        } else {
            $oggi = Carbon::now();
            $query->whereYear('data', $oggi->year)->whereMonth('data', $oggi->month);
        }
    }
}
