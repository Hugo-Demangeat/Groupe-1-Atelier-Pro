<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Evenement;

class Salle extends Model
{
    public function evenements (): HasMany {
        return $this->HasMany(Evenement::class);
    }

    protected $fillable = [
        'nomSalle',
        'batiment',
        'capacite',
        'disponible',
        'description',
        'image',
    ];
}
