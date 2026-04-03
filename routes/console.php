<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;
use App\Models\Evenement;
use App\Mail\RappelMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;



Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mail:test-rappel', function () {
    $this->info('Test d\'envoi de mails de rappel...');
    
    $tomorrow = Carbon::tomorrow();
    
    $this->line("Recherche des événements pour le {$tomorrow->format('d/m/Y')}");

    $evenements = Evenement::whereDate('dateDebut', $tomorrow->toDateString())
        ->with(['reservation' => function($query) {
            $query->where('actif', true);
        }])
        ->get();

    $this->line("Nombre d'événements trouvés: " . $evenements->count());
    
    if ($evenements->isEmpty()) {
        $this->warn('Aucun événement trouvé pour demain.');
        
        // Debug: afficher tous les événements
        $allEvents = Evenement::select('id', 'nomEvenement', 'dateDebut')->get();
        $this->line("\nTous les événements dans la base:");
        foreach ($allEvents as $evt) {
            $this->line("  - {$evt->nomEvenement} : {$evt->dateDebut}");
        }
        return;
    }

    $emailsSent = 0;

    foreach ($evenements as $evenement) {
        $this->line("Événement: {$evenement->nomEvenement}");
        
        if ($evenement->reservation->isEmpty()) {
            $this->warn("  Aucune réservation pour cet événement.");
            continue;
        }

        foreach ($evenement->reservation as $user) {
            try {
                Mail::to($user->email)->send(new RappelMail($evenement, $user));
                $this->info("  ✓ Email envoyé à {$user->email}");
                $emailsSent++;
            } catch (\Exception $e) {
                $this->error("  ✗ Erreur envoi à {$user->email} : " . $e->getMessage());
            }
        }
    }
    
    $this->info("\nTotal: {$emailsSent} email(s) envoyé(s).");
})->purpose('Tester l\'envoi des mails de rappel pour les événements de demain');

Schedule::call(function () {
    $tomorrow = Carbon::tomorrow();

    $evenements = Evenement::whereDate('dateDebut', $tomorrow->toDateString())
        ->with(['reservation' => function($query) {
            $query->where('actif', true);
        }])
        ->get();

    $emailsSent = 0;

    foreach ($evenements as $evenement) {
        foreach ($evenement->reservation as $user) {
            try {
                Mail::to($user->email)->send(new RappelMail($evenement, $user));
                $emailsSent++;
            } catch (\Exception $e) {
                \Log::error("Erreur envoi rappel à {$user->email} : " . $e->getMessage());
            }
        }
    }
    \Log::info("Rappels événements : {$emailsSent} email(s) envoyé(s).");
})->dailyAt('19:00');
