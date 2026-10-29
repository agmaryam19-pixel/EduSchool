<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    use HasFactory;

    protected $table = 'professeurs';

    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'telephone',
        'specialite',
        'statut',
        'matiere_id',
    ];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'matiere_id');
    }

    public function emploisDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'professeur_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
