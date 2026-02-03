<?php

namespace App\Http\Controllers;

use App\Services\PanneTypeService;
use App\Services\FirestoreService;


class PanneTypeControllerOperation extends Controller
{
    protected PanneTypeService $service;
   protected FirestoreService $firestore;

    public function __construct(PanneTypeService $service)
    {
        $this->service = $service;
        $this->firestore = new FirestoreService();
    }

    public function montantTotal()
    {
        $total = $this->service->totalMontants();

        return response()->json([
            'status' => 'success',
            'total_montant' => $total
        ]);
    }
}

