<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'nom',
        'niveau',
        'salle',
        'annee_scolaire',
    ];

    public function eleves()
    {
        return $this->hasMany(Eleve::class, 'classe_id');
    }

    public function emploisDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'classe_id');
    }
}
