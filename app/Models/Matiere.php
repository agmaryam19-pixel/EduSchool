<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    protected $table = 'matieres';

    protected $fillable = [
        'nom',
        'code',
        'description',
        'statut',
    ];

    public function professeurs()
    {
        return $this->hasMany(Professeur::class, 'matiere_id');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'matiere_id');
    }

    public function absences()
    {
        return $this->hasMany(Absence::class, 'matiere_id');
    }

    public function emploisDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'matiere_id');
    }
}
