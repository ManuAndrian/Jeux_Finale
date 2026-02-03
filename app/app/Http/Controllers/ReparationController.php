<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Firebase_data\ReparationService;


class ReparationController extends Controller
{
    public function __construct(
        private ReparationService $reparationService
    ) {}

    public function byVoiture(string $voitureId)
    {
        $data = $this->reparationService
            ->getReparationsParVoiture($voitureId);

        if (!$data) {
            return response()->json(['message' => 'Voiture introuvable'], 404);
        }

        return response()->json($data);
    }
}
