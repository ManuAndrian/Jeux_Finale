<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Voiture extends Model
{
    use HasFactory;

    protected $table = 'voitures';

    protected $fillable = [
        'idUtilisateur',
        'matricule',
        'marque',
        'modele',
        'annee',
        'dateAjout',
    ];

    protected $dates = [
        'dateAjout',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'idUtilisateur');
    }

    public function pannes()
    {
        return $this->hasMany(Panne::class, 'idVoiture');
    }
}
