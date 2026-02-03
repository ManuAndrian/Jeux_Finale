<?php

namespace App\Http\Controllers;

use App\Services\PanneService;
use App\Services\FirestoreService;
use Illuminate\Http\JsonResponse;

class PanneController extends Controller
{
    protected PanneService $panneService;
    protected FirestoreService $fs;

    public function __construct(PanneService $panneService,FirestoreService $f)
    {
        $this->panneService = $panneService;
        $this->fs = $f;
    }

  public function voituresEnPanne()
{
    $data = $this->panneService->getDashboardData(); // ['pannes'=>..., 'voitures'=>..., 'utilisateurs'=>...]

    return response()->json([
        'status' => 'success',
        'count' => [
            'pannes' => count($data['pannes'] ?? []),
            'voitures' => count($data['voitures'] ?? []),
            'utilisateurs' => count($data['utilisateurs'] ?? [])
        ],
        'data' => $data,
    ]);
}

  public function insert(): JsonResponse
    {
        try {
            $result = $this->fs->createVoiture([
               'annee' => 2021,
            'dateAjout' => '2026-02-20T00:00:00+03:00',
            'idUtilisateur' => '8uimt9mVUsbXTckHFQ4tPc0vbaf1',
            'marque' => 'Honda',
            'matricule' => 'CIV-908',
            'modele' => 'Civic',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Voiture créée avec succès',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la création de la voiture',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    }
