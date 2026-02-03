<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\PanneType;
use App\Models\Panne;
use App\Models\Voiture;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Log;

class FirestoreService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = "https://firestore.googleapis.com/v1/projects/"
            . env('FIREBASE_PROJECT_ID')
            . "/databases/(default)/documents";
    }

    /** Synchronisation Postgres → Firebase pour PanneType */

public function createDocument(string $collection, array $fields)
{
    $apiKey = env('FIREBASE_API_KEY');

    if (!$apiKey) {
        throw new \Exception("FIREBASE_API_KEY non défini");
    }

    $url = "{$this->baseUrl}/{$collection}?key={$apiKey}";

    try {
        $response = Http::timeout(60)->post($url, [
            'fields' => [
                'nom' => ['stringValue' => $fields['nom']],
                'duree' => ['integerValue' => (string)$fields['duree']],
                'prix' => ['doubleValue' => (float)$fields['prix']],
                'description' => ['stringValue' => $fields['description'] ?? ''],
            ]
        ]);

        if ($response->failed()) {
            throw new \Exception($response->body());
        }

        return $response->json();

    } catch (\Throwable $e) {
        Log::error('Firestore CREATE error: ' . $e->getMessage());
        Log::info('Firestore CREATE URL: ' . $url);
        Log::info('Firestore CREATE Payload: ' . json_encode($fields));

        throw $e;
    }
}

/**
 * Méthode générique pour supprimer un document dans Firebase
 */

public function deleteDocument(string $collection, string $id): bool
{
    $apiKey = env('FIREBASE_API_KEY');

    if (!$apiKey) {
        throw new \Exception("FIREBASE_API_KEY non défini dans le .env");
    }

    $url = "{$this->baseUrl}/{$collection}/{$id}?key={$apiKey}";
    try {
        Log::info('Firestore DELETE URL: ' . $url);

        $response = Http::timeout(15)->delete($url);

        // 404 = document déjà supprimé → on considère OK
        if ($response->status() === 404) {
            Log::warning("Firestore document {$id} déjà supprimé");
            return true;
        }

        if ($response->failed()) {
            throw new \Exception($response->body());
        }

        Log::info('Firestore DELETE OK');
        return true;

    } catch (\Throwable $e) {
        Log::error('Erreur Firestore DELETE: ' . $e->getMessage());
        throw $e;
    }
}

/* GETTER */ 

public function getAllDocuments(string $collection): array
{
    $apiKey = env('FIREBASE_API_KEY');

    if (!$apiKey) {
        throw new \Exception("FIREBASE_API_KEY non défini");
    }

    $url = "{$this->baseUrl}/{$collection}?key={$apiKey}";

    try {
        Log::info('Firestore GET URL: ' . $url);

        $response = Http::timeout(30)->get($url);

        if ($response->failed()) {
            throw new \Exception($response->body());
        }

        $data = $response->json();

        if (!isset($data['documents'])) {
            return [];
        }

        return array_map(function ($doc) {
            $fields = [];
            if (isset($doc['fields'])) {
                foreach ($doc['fields'] as $key => $value) {
                    // Firestore utilise des types : stringValue, integerValue, doubleValue, timestampValue...
                    $fields[$key] = reset($value); // prend juste la valeur, pas le type
                }
            }

            return array_merge(['id' => basename($doc['name'])], $fields);
        }, $data['documents']);

    } catch (\Throwable $e) {
        Log::error('Firestore GET error: ' . $e->getMessage());
        throw $e;
    }
}


public function getDocumentById(string $collection, string $id): array
{
    $apiKey = env('FIREBASE_API_KEY');

    if (!$apiKey) {
        throw new \Exception("FIREBASE_API_KEY non défini");
    }

    $url = "{$this->baseUrl}/{$collection}/{$id}?key={$apiKey}";

    try {
        $response = Http::timeout(30)->get($url);

        if ($response->status() === 404) {
            throw new \Exception("Document introuvable");
        }

        if ($response->failed()) {
            throw new \Exception($response->body());
        }

        $doc = $response->json();

        // Extraire l'ID
        $result = [
            'id' => basename($doc['name']),
        ];

        // Extraire tous les champs
        foreach ($doc['fields'] ?? [] as $fieldName => $fieldValue) {
            // Vérifier chaque type possible
            if (isset($fieldValue['stringValue'])) {
                $result[$fieldName] = $fieldValue['stringValue'];
            } elseif (isset($fieldValue['integerValue'])) {
                $result[$fieldName] = (int)$fieldValue['integerValue'];
            } elseif (isset($fieldValue['doubleValue'])) {
                $result[$fieldName] = (float)$fieldValue['doubleValue'];
            } elseif (isset($fieldValue['booleanValue'])) {
                $result[$fieldName] = (bool)$fieldValue['booleanValue'];
            } elseif (isset($fieldValue['referenceValue'])) {
                // Pour les références, extraire juste l'ID
                $result[$fieldName] = basename($fieldValue['referenceValue']);
            } else {
                $result[$fieldName] = null;
            }
        }

        return $result;

    } catch (\Throwable $e) {
        Log::error('Firestore GET ONE error: ' . $e->getMessage());
        throw $e;
    }
}


public function createVoiture(array $data)
{
    $apiKey = env('FIREBASE_API_KEY');

    $url = "{$this->baseUrl}/voitures?key={$apiKey}";

    return Http::post($url, [
        'fields' => [
            'annee' => ['integerValue' => $data['annee']],
            'dateAjout' => ['timestampValue' => $data['dateAjout']],
            'idUtilisateur' => ['stringValue' => $data['idUtilisateur']],
            'marque' => ['stringValue' => $data['marque']],
            'matricule' => ['stringValue' => $data['matricule']],
            'modele' => ['stringValue' => $data['modele']],
        ]
    ])->json();
}

    }
        



