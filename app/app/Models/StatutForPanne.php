<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StatutForPanne extends Model
{
    use HasFactory;

    protected $table = 'statut_for_panne';

    protected $fillable = [
        'statut',
        'dateHeure',
    ];

    protected $dates = [
        'dateHeure',
    ];
}
