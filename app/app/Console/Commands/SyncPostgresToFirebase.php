<?php
// app/Console/Commands/SyncPostgresToFirebase.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirestoreService;

class SyncPostgresToFirebase extends Command
{
    protected $signature = 'sync:postgres-firebase';
    protected $description = 'Synchronise toutes les entités Postgres vers Firebase';

    protected FirestoreService $syncService;

    public function __construct(FirestoreService $syncService)
    {
        parent::__construct();
        $this->syncService = $syncService;
    }

    public function handle()
    {
        $panneTypes = $this->syncService->syncPanneTypes();
        $pannes = $this->syncService->syncPannes();
        $voitures = $this->syncService->syncVoitures();
        $utilisateurs = $this->syncService->syncUtilisateurs();

        $this->info("Synchronisation terminée :");
        $this->info("PanneTypes : $panneTypes");
        $this->info("Pannes : $pannes");
        $this->info("Voitures : $voitures");
        $this->info("Utilisateurs : $utilisateurs");
    }
}
