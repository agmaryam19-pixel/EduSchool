<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    use HasFactory;

    protected $fillable = [
        'prenom',
        'nom',
        'date_naissance',
        'lieu_naissance',
        'genre',
        'nationalite',
        'photo',
        'identifiant',
        'classe_id',
        'annee_scolaire',
        'date_inscription',
        'email',
        'telephone',
        'nom_responsable',
        'lien_parente',
        'telephone_responsable',
        'statut',
    ];

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'eleve_id');
    }

    public function absences()
    {
        return $this->hasMany(Absence::class, 'eleve_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
