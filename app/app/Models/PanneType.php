<?php

// app/Models/PanneType.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanneType extends Model
{
    use HasFactory;
    protected $table = 'panneType';
    protected $fillable = ['nom', 'duree', 'prix', 'description'];
}



