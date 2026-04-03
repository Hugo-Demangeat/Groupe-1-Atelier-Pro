<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\TypeMateriel;
use App\Models\Evenement;

class Materiel extends Model
{
    protected $fillable = [
        'nomMateriel',
        'idTypeMateriel',
        'reference',
        'etat',
        'description',
        'idSalle',
        'localisationStockage',
        'disponible'
    ];

    public function typeMateriel()
    {
        return $this->belongsTo(TypeMateriel::class, 'idTypeMateriel');
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class, 'idSalle');
    }
}
