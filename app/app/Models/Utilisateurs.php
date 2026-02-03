<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Utilisateur extends Model
{
    use HasFactory;

    protected $table = 'utilisateurs';

    protected $fillable = [
        'email',
        'motDePasse',
        'dateCreation',
    ];

    protected $dates = [
        'dateCreation',
    ];

    public function voitures()
    {
        return $this->hasMany(Voiture::class, 'idUtilisateur');
    }
}
