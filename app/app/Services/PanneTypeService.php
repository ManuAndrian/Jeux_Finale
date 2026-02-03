<?php

namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Models\PanneType;
use Illuminate\Support\Facades\Http;

class PanneTypeService
{
    public function getAllTypes(): array
    {
        $types = PanneType::all();

        // Formate les données pour le front
        return $types->map(function($t) {
            return [
                'id' => $t->id,
                'nom' => $t->nom,
                'duree' => $t->duree,
                'prix' => $t->prix,
                'description' => $t->description,
            ];
        })->toArray();
    }

    public function totalMontants(): float
{
    $total = DB::table('panneType')->sum('prix');
    return (float) $total;
}
    }
