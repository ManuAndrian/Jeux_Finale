<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PanneDetails extends Model
{
    use HasFactory;

    protected $table = 'panne_details';

    protected $fillable = [
        'idPanne',
        'idPanneType',
    ];

    public function panne()
    {
        return $this->belongsTo(Panne::class, 'idPanne');
    }

    public function type()
    {
        return $this->belongsTo(PanneType::class, 'idPanneType');
    }
}
