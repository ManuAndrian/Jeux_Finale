<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PanneStatut extends Model
{
    use HasFactory;

    protected $table = 'panne_statuts';

    protected $fillable = [
        'idPanne',
        'idStatutForPanne',
        'dateHeure',
    ];

    protected $dates = [
        'dateHeure',
    ];

    public function panne()
    {
        return $this->belongsTo(Panne::class, 'idPanne');
    }

    public function statut()
    {
        return $this->belongsTo(StatutForPanne::class, 'idStatutForPanne');
    }
}
