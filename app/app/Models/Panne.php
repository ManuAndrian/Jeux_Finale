<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Panne extends Model
{
    use HasFactory;

    protected $table = 'pannes';

    protected $fillable = [
        'idVoiture',
        'dateHeure',
    ];

    protected $dates = [
        'dateHeure',
    ];

    public function voiture()
    {
        return $this->belongsTo(Voiture::class, 'idVoiture');
    }

    public function details()
    {
        return $this->hasMany(PanneDetails::class, 'idPanne');
    }
}
