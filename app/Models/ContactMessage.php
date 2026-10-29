<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    public const STATUT_NOUVEAU = 'Nouveau';
    public const STATUT_EN_COURS = 'En cours';
    public const STATUT_TRAITE = 'Traité';

    public const STATUTS = [
        self::STATUT_NOUVEAU,
        self::STATUT_EN_COURS,
        self::STATUT_TRAITE,
    ];

    protected $fillable = [
        'nom_complet',
        'email',
        'sujet',
        'message',
        'statut',
    ];

    public static function statutLabels(): array
    {
        return [
            self::STATUT_NOUVEAU => 'Nouveau',
            self::STATUT_EN_COURS => 'En cours',
            self::STATUT_TRAITE => 'Traité',
        ];
    }
}
