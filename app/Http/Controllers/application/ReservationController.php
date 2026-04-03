<?php

namespace App\Http\Controllers\Application;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationMail;

class ReservationController extends Controller
{



    public function store(Request $request, Evenement $evenement)
    {
        $userId = auth()->id();

        if ($evenement->reservation()->where('user_id', $userId)->exists()) {
            return back()->with('warning', 'Vous êtes déjà inscrit à cet événement.');
        }

        $placesReservees = $evenement->reservation()->count();
        $max = $evenement->nbPlacesMax ?? 0;

        if ($max > 0 && $placesReservees >= $max) {
            return back()->with('warning', 'Aucune place disponible.');
        }

        $evenement->reservation()->attach($userId);

        // Envoyer une notification à l'organisateur
        $organisateur = $evenement->auteurUser;
        if ($organisateur && $organisateur->email) {
            try {
                Mail::to($organisateur->email)->send(
                    new ReservationMail($evenement, auth()->user(), $organisateur)
                );
            } catch (\Exception $e) {
                // Log l'erreur mais ne pas bloquer la réservation
                \Log::error('Erreur envoi email réservation: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Réservation enregistrée.');
    }



    public function destroy(Evenement $evenement, User $user)
    {
        $authId = auth()->id();

        if ($user->id !== $authId) {
            abort(403);
        }

        $evenement->reservation()->detach($user->id);

        return back()->with('success', 'Votre réservation a été annulée.');
    }
}
