<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class AppuntamentoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Appointment::with('client');

        if ($request->filled('data')) {
            $query->whereDate('data', $request->input('data'));
        } elseif ($request->filled('mese')) {
            [$anno, $mese] = explode('-', $request->input('mese'));
            $query->whereYear('data', $anno)->whereMonth('data', $mese);
        } else {
            $query->where('data', '>=', Carbon::today());
        }

        if ($request->filled('stato')) {
            $query->where('stato', $request->input('stato'));
        }

        $appuntamenti = $query->orderBy('data')->orderBy('ora_inizio')->paginate(20);

        return view('appuntamenti.index', compact('appuntamenti'));
    }

    public function create(Request $request): View
    {
        $clienti = Client::orderBy('cognome')->orderBy('nome')->get();
        $clienteSelezionato = $request->filled('client_id') ? $request->input('client_id') : null;

        return view('appuntamenti.create', compact('clienti', 'clienteSelezionato'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id'   => ['required', 'exists:clients,id'],
            'data'        => ['required', 'date'],
            'ora_inizio'  => ['required', 'date_format:H:i'],
            'ora_fine'    => ['required', 'date_format:H:i', 'after:ora_inizio'],
            'servizio'    => ['required', 'string', 'max:200'],
            'prezzo'      => ['required', 'numeric', 'min:0'],
            'stato'       => ['required', 'in:confermato,completato,annullato'],
            'note'        => ['nullable', 'string', 'max:1000'],
        ]);

        Appointment::create($validated);

        return redirect()->route('appuntamenti.index')->with('success', 'Appuntamento aggiunto.');
    }

    public function show(Appointment $appuntamento): View
    {
        return view('appuntamenti.show', compact('appuntamento'));
    }

    public function edit(Appointment $appuntamento): View
    {
        $clienti = Client::orderBy('cognome')->orderBy('nome')->get();

        return view('appuntamenti.edit', compact('appuntamento', 'clienti'));
    }

    public function update(Request $request, Appointment $appuntamento): RedirectResponse
    {
        $validated = $request->validate([
            'client_id'   => ['required', 'exists:clients,id'],
            'data'        => ['required', 'date'],
            'ora_inizio'  => ['required', 'date_format:H:i'],
            'ora_fine'    => ['required', 'date_format:H:i', 'after:ora_inizio'],
            'servizio'    => ['required', 'string', 'max:200'],
            'prezzo'      => ['required', 'numeric', 'min:0'],
            'stato'       => ['required', 'in:confermato,completato,annullato'],
            'note'        => ['nullable', 'string', 'max:1000'],
        ]);

        $appuntamento->update($validated);

        return redirect()->route('appuntamenti.show', $appuntamento)->with('success', 'Appuntamento aggiornato.');
    }

    public function destroy(Appointment $appuntamento): RedirectResponse
    {
        $appuntamento->delete();

        return redirect()->route('appuntamenti.index')->with('success', 'Appuntamento eliminato.');
    }
}
