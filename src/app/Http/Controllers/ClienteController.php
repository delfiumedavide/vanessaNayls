<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Client::withCount('appointments');

        if ($request->filled('cerca')) {
            $cerca = $request->input('cerca');
            $query->where(function ($q) use ($cerca) {
                $q->where('nome', 'like', "%{$cerca}%")
                  ->orWhere('cognome', 'like', "%{$cerca}%")
                  ->orWhere('telefono', 'like', "%{$cerca}%")
                  ->orWhere('email', 'like', "%{$cerca}%");
            });
        }

        $clienti = $query->orderBy('cognome')->orderBy('nome')->paginate(20);

        return view('clienti.index', compact('clienti'));
    }

    public function create(): View
    {
        return view('clienti.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome'         => ['required', 'string', 'max:100'],
            'cognome'      => ['required', 'string', 'max:100'],
            'telefono'     => ['nullable', 'string', 'max:20'],
            'email'        => ['nullable', 'email', 'max:150'],
            'data_nascita' => ['nullable', 'date'],
            'note'         => ['nullable', 'string', 'max:1000'],
        ]);

        Client::create($validated);

        return redirect()->route('clienti.index')->with('success', 'Cliente aggiunto con successo.');
    }

    public function show(Client $cliente): View
    {
        $appuntamenti = $cliente->appointments()
                                ->orderByDesc('data')
                                ->orderByDesc('ora_inizio')
                                ->paginate(10);

        return view('clienti.show', compact('cliente', 'appuntamenti'));
    }

    public function edit(Client $cliente): View
    {
        return view('clienti.edit', compact('cliente'));
    }

    public function update(Request $request, Client $cliente): RedirectResponse
    {
        $validated = $request->validate([
            'nome'         => ['required', 'string', 'max:100'],
            'cognome'      => ['required', 'string', 'max:100'],
            'telefono'     => ['nullable', 'string', 'max:20'],
            'email'        => ['nullable', 'email', 'max:150'],
            'data_nascita' => ['nullable', 'date'],
            'note'         => ['nullable', 'string', 'max:1000'],
        ]);

        $cliente->update($validated);

        return redirect()->route('clienti.show', $cliente)->with('success', 'Cliente aggiornato.');
    }

    public function destroy(Client $cliente): RedirectResponse
    {
        $cliente->delete();

        return redirect()->route('clienti.index')->with('success', 'Cliente eliminato.');
    }
}
