<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PanneType;

class PanneTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['nom' => 'Frein', 'duree' => 2, 'prix' => 50, 'description' => 'Réparation ou remplacement des freins'],
            ['nom' => 'Vidange', 'duree' => 1, 'prix' => 30, 'description' => 'Changement d\'huile moteur'],
            ['nom' => 'Filtre', 'duree' => 1, 'prix' => 20, 'description' => 'Remplacement des filtres (air, huile, carburant)'],
            ['nom' => 'Batterie', 'duree' => 2, 'prix' => 70, 'description' => 'Changement de batterie'],
            ['nom' => 'Amortisseurs', 'duree' => 3, 'prix' => 120, 'description' => 'Remplacement des amortisseurs'],
            ['nom' => 'Embrayage', 'duree' => 4, 'prix' => 200, 'description' => 'Réparation ou remplacement de l\'embrayage'],
            ['nom' => 'Pneus', 'duree' => 2, 'prix' => 60, 'description' => 'Changement ou réparation des pneus'],
            ['nom' => 'Système de refroidissement', 'duree' => 3, 'prix' => 90, 'description' => 'Réparation du radiateur et du circuit de refroidissement'],
        ];

        foreach ($types as $type) {
            PanneType::create($type);
        }
    }
}
