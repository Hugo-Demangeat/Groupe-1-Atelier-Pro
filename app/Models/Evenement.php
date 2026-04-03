<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Materiel;
use App\Models\Salle;
use App\Models\User;

class Evenement extends Model
{

    protected $fillable = [
        'nomEvenement',
        'description',
        'auteur',
        'salle',
        'dateDebut',
        'dateFin',
        'typeEvenement',
        'publicCible',
        'nbPlacesMax',
        'inscriptionRequise',
        'lienVisio',
        'pdf',
    ];

    public function materiel (): BelongsToMany {
        return $this->belongsToMany(Materiel::class, 'materiel_evenement', 'evenement', 'materiel');
    }

    public function salleEvent(): BelongsTo {
        return $this->belongsTo(Salle::class, 'salle');
    }

    public function auteurUser(): BelongsTo {
        return $this->belongsTo(User::class, 'auteur');
    }

    public function reservation(): BelongsToMany {
        return $this->belongsToMany(User::class, 'user_evenement', 'evenement_id', 'user_id')->withTimestamps();
    }
}
