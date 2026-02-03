<?php

namespace App\Services\Firebase_data;

use App\Services\FirestoreService;

class ReparationService
{
    protected FirestoreService $firestoreService;

    public function __construct()
    {
        $this->firestoreService = new FirestoreService();
    }

    public function getReparationsParVoiture()
    {
        // 1️⃣ Récupérer toutes les voitures
        $voitures = $this->firestoreService->getAllDocuments('voitures');
        
        // 2️⃣ Récupérer toutes les pannes
        $pannes = $this->firestoreService->getAllDocuments('pannes');
        
        // 3️⃣ Récupérer tous les détails et types
        $detailsCollection = $this->firestoreService->getAllDocuments('panneDetails');
        $typeCollection = $this->firestoreService->getAllDocuments('panneTypes');
        
        // 4️⃣ Récupérer tous les statuts
        $statutsCollection = $this->firestoreService->getAllDocuments('panneStatut');
        $statutsInfo = $this->firestoreService->getAllDocuments('statutForPanne');
        $resultatsParVoiture = [];
        // Parcourir toutes les voitures
        foreach ($voitures as $voiture) {
            // Extraire l'ID de la voiture
            $voitureId = $this->extraireId($voiture);
            
            if (!$voitureId) {
                continue;
            }
            
            $resultats = [];
            
            foreach ($pannes as $panne) {
                // Extraire l'ID de la voiture depuis la panne
                $panneVoitureId = $this->extraireIdVoitureDePanne($panne);
                
                if ($panneVoitureId !== $voitureId) {
                    continue;
                }
                
                // Détail de la panne
                $detail = collect($detailsCollection)
                    ->firstWhere('idPanne', $panne['id']);
                
                // Type de panne
                $type = null;
                if ($detail) {
                    $typeDoc = collect($typeCollection)
                        ->firstWhere('id', $detail['idPanneType'] ?? null);
                    $type = $typeDoc['nom'] ?? null;
                }
                
                // Dernier statut
                $statut = $this->trouverDernierStatut(
                    $panne['id'],
                    $statutsCollection,
                    $statutsInfo
                );
                
                $resultats[] = [
                    'panneId' => $panne['id'],
                    'date' => $panne['dateHeure'] ?? null,
                    'type' => $type,
                    'statut' => $statut,
                ];
            }
            
            $resultatsParVoiture[] = [
                'voiture' => $voiture,
                'reparations' => $resultats,
            ];
        }
        return $resultatsParVoiture;
    }
    
    /**
     * Extrait l'ID d'un document Firestore
     */
    private function extraireId(array $document)
    {
        if (isset($document['name'])) {
            return basename($document['name']);
        } 
        
        if (isset($document['id'])) {
            return $document['id'];
        }
        
        if (isset($document['document']['name'])) {
            return basename($document['document']['name']);
        }
        
        return $document['fields']['id']['stringValue'] ?? 
               $document['fields']['idVoiture']['stringValue'] ?? 
               $document['fields']['id']['integerValue'] ?? 
               null;
    }
    
    /**
     * Extrait l'ID de la voiture d'une panne
     */
    private function extraireIdVoitureDePanne(array $panne)
    {
        if (isset($panne['fields']['idVoiture']['stringValue'])) {
            return basename($panne['fields']['idVoiture']['stringValue']);
        }
        
        if (isset($panne['fields']['idVoiture']['referenceValue'])) {
            return basename($panne['fields']['idVoiture']['referenceValue']);
        }
        
        return $panne['idVoiture'] ?? null;
    }
    
    /**
     * Trouve le dernier statut d'une panne
     */
    private function trouverDernierStatut(string $panneId, array $statutsCollection, array $statutsInfo)
    {
        $panneStatuts = collect($statutsCollection)
            ->where('idPanne', $panneId)
            ->sortByDesc('dateHeure');
        
        $dernierStatut = $panneStatuts->first();
        
        if ($dernierStatut) {
            $statutDoc = collect($statutsInfo)
                ->firstWhere('id', $dernierStatut['idStatutForPanne'] ?? null);
            return $statutDoc['statut'] ?? null;
        }
        
        return null;
    }
}