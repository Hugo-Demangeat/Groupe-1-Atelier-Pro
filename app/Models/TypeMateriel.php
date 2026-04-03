<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Materiel;

class TypeMateriel extends Model
{
    // préciser le nom exact de la table
    protected $table = 'typemateriels';

    protected $fillable = ['nomType'];

    public function materiel(): HasMany
    {
        return $this->hasMany(Materiel::class, 'idTypeMateriel');
    }
}

