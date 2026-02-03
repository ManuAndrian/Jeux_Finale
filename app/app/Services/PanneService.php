<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Google\Auth\Credentials\ServiceAccountCredentials;

class PanneService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = "https://firestore.googleapis.com/v1/projects/"
            . env('FIREBASE_PROJECT_ID')
            . "/databases/(default)/documents";
    }

    /**
     * 🔐 Génère le token OAuth pour Firestore
     */
    private function getAccessToken(): string
    {
        $scopes = ['https://www.googleapis.com/auth/datastore'];

        $credentials = new ServiceAccountCredentials(
            $scopes,
            json_decode(file_get_contents(config('firebase.credentials')), true)
        );

        $token = $credentials->fetchAuthToken();

        return $token['access_token'];
    }

  
 public function getPannesPrixEtDuree(): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->get($this->baseUrl . "/pannes");

        if (!$response->ok()) {
            return [];
        }

        $pannes = $response->json()['documents'] ?? [];

        // Transformer les documents Firestore en tableau simple
        $resultats = [];
        foreach ($pannes as $doc) {
            $fields = $doc['fields'] ?? [];
            $resultats[] = [
                'id' => basename($doc['name']),
                'data' => $fields
            ];
        }

        return $resultats;
    }


    /**
     * Fonction générique pour récupérer et transformer une collection
     */
    private function getCollection(string $collectionName): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/{$collectionName}");

        if (!$response->ok()) {
            return [];
        }

        $documents = $response->json()['documents'] ?? [];
        $resultats = [];

        foreach ($documents as $doc) {
            $fields = $doc['fields'] ?? [];
            $flat = [];

            foreach ($fields as $key => $value) {
                if (isset($value['stringValue'])) $flat[$key] = $value['stringValue'];
                elseif (isset($value['integerValue'])) $flat[$key] = (int) $value['integerValue'];
                elseif (isset($value['timestampValue'])) $flat[$key] = $value['timestampValue'];
                else $flat[$key] = $value;
            }

            $resultats[] = [
                'id' => basename($doc['name']),
                ...$flat
            ];
        }

        return $resultats;
    }

    /**
     * Récupérer toutes les données importantes en même temps
     */
    public function getDashboardData(): array
    {
        return [
            'pannes' => $this->getCollection('pannes'),
            'voitures' => $this->getCollection('voitures'),
            'utilisateurs' => $this->getCollection('utilisateurs'),
        ];
    }
}

