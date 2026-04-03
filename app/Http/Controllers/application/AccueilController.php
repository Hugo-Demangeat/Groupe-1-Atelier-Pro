<?php

namespace App\Http\Controllers\application;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index()
    {
        // Récupérer les 6 derniers événements créés
        $evenements = Evenement::with(['salleEvent', 'auteurUser'])
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('app.accueil', compact('evenements'));
    }
}
