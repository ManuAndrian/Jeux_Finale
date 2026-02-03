<?php

namespace App\Http\Controllers;

use App\Services\PanneTypeService;
use Illuminate\Http\Request;
use App\Models\PanneType;
use Illuminate\Support\Facades\DB;
use App\Services\FirestoreService;


class PanneTypeController extends Controller
{
    protected PanneTypeService $service;
   protected FirestoreService $firestore;

    public function __construct(PanneTypeService $service)
    {
        $this->service = $service;
        $this->firestore = new FirestoreService();
    }

    public function index()
    {
       // $this->createFromFirebase();
        $types = $this->service->getAllTypes();

        return response()->json([
            'status' => 'success',
            'count' => count($types),
            'data' => $types
        ]);
    }

    // POST /panne-types

public function store(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string',
        'duree' => 'required|integer',
        'prix' => 'required|numeric',
        'description' => 'nullable|string',
    ]);

    DB::beginTransaction();

try {
    // 1. Firestore
    $firestoreDoc = $this->firestore->createDocument('panneTypes', [
        'nom' => $request->nom,
        'duree' => $request->duree,
        'prix' => $request->prix,
        'description' => $request->description,
    ]);

    $firestoreId = basename($firestoreDoc['name']);

    // 2. Postgres
    $panneType = PanneType::create([
        'nom' => $request->nom,
        'duree' => $request->duree,
        'prix' => $request->prix,
        'description' => $request->description,
        'firestore_id' => $firestoreId
    ]);

    DB::commit();

    return response()->json($panneType, 201);

} catch (\Throwable $e) {
    DB::rollBack();
    return response()->json([
        'message' => 'Erreur création',
        'error' => $e->getMessage()
    ], 500);
    }
}

public function createFromFirebase()
{
    DB::beginTransaction();

    try {
        $firebaseTypes = $this->firestore->getAllDocuments('panneTypes');

        foreach ($firebaseTypes as $type) {

            PanneType::updateOrCreate(
                // 🔑 clé unique
                ['firestore_id' => $type['id']],

                // 📦 données
                [
                    'nom' => $type['nom'],
                    'duree' => $type['duree'],
                    'prix' => $type['prix'],
                    'description' => $type['description'],
                ]
            );
        }
        DB::commit();

        return response()->json([
            'message' => 'Synchronisation Firebase → Postgres réussie',
            'count' => count($firebaseTypes)
        ]);
    } catch (\Throwable $e) {

        DB::rollBack();

        return response()->json([
            'message' => 'Erreur synchronisation',
            'error' => $e->getMessage()
        ], 500);
    }
}

    // GET /panne-types/{id}
    public function show($id)
    {
        $panneType = PanneType::findOrFail($id);
        return response()->json($panneType);
    }

    // PUT /panne-types/{id}
    public function update(Request $request, $id)
    {
        $panneType = PanneType::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'sometimes|required|string',
            'duree' => 'sometimes|required|integer',
            'prix' => 'sometimes|required|numeric',
            'description' => 'nullable|string',
        ]);

        $panneType->update($validated);
        return response()->json($panneType);
    }

    // DELETE /panne-types/{id}

public function destroy($id)
{
    DB::beginTransaction();

    try {
        $panneType = PanneType::findOrFail($id);

        // 🔥 1. Supprimer dans Firestore
        if ($panneType->firestore_id) {
            app(FirestoreService::class)->deleteDocument(
                'panneTypes',
                $panneType->firestore_id
            );
        }

        // 🗑️ 2. Supprimer dans Postgres
        $panneType->delete();

        DB::commit();

        return response()->json([
            'message' => 'Intervention supprimée avec succès'
        ], 200);

    } catch (\Throwable $e) {
        DB::rollBack();

        return response()->json([
            'message' => 'Erreur lors de la suppression',
            'error' => $e->getMessage()
        ], 500);
    }
}

}

