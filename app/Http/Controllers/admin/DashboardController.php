<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Evenement;
use App\Models\Materiel;
use App\Models\Salle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users_pending' => User::where('actif', false)->count(),
            'total_users' => User::count(),
            'total_evenements' => Evenement::count(),
            'total_materiels' => Materiel::count(),
            'total_salles' => Salle::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
