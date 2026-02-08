<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Appointment;
use App\Models\Incasso;
use App\Models\Uscita;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        $oggi = Carbon::today();
        $meseCorrente = $oggi->month;
        $annoCorrente = $oggi->year;

        $data = [
            'totale_clienti'       => Client::count(),
            'appuntamenti_oggi'    => Appointment::whereDate('data', $oggi)->count(),
            'appuntamenti_settimana' => Appointment::whereBetween('data', [
                $oggi->startOfWeek()->toDateString(),
                $oggi->endOfWeek()->toDateString(),
            ])->count(),
            'incassi_mese'         => Incasso::whereMonth('data', $meseCorrente)
                                              ->whereYear('data', $annoCorrente)
                                              ->sum('importo'),
            'uscite_mese'          => Uscita::whereMonth('data', $meseCorrente)
                                            ->whereYear('data', $annoCorrente)
                                            ->sum('importo'),
            'prossimi_appuntamenti' => Appointment::with('client')
                                                  ->where('data', '>=', $oggi)
                                                  ->where('stato', 'confermato')
                                                  ->orderBy('data')
                                                  ->orderBy('ora_inizio')
                                                  ->limit(5)
                                                  ->get(),
        ];

        $data['utili_mese'] = $data['incassi_mese'] - $data['uscite_mese'];

        return view('dashboard', $data);
    }
}
