<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colis extends Model
{
    use HasFactory;

    protected $table = 'colis';

    protected $fillable = [
        'numero_suivi',
        'expediteur',
        'destinataire',
        'telephone',
        'adresse_depart',
        'adresse_arrivee',
        'statut',
        'date_envoi',
        'date_livraison'
    ];
}