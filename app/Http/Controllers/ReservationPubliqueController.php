<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationPubliqueController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_complet' => ['required', 'string', 'max:120'],
            'telephone' => ['required', 'string', 'max:30'],
            'activite' => ['required', 'string', 'max:100'],
            'date_souhaitee' => ['required', 'date'],
            'niveau' => ['required', 'string', 'max:50'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        Reservation::create([
            'nom_complet' => $data['nom_complet'],
            'telephone' => $data['telephone'],
            'activite' => $data['activite'],
            'date_souhaitee' => $data['date_souhaitee'],
            'niveau' => $data['niveau'],
            'message' => $data['message'] ?? null,
            'statut' => 'en_attente',
        ]);

        return redirect('/#reservation')->with('success', 'Demande envoyée. Le centre vous confirme rapidement.');
    }
}