<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;

class FirebaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('firebase.firestore', function () {
            $factory = (new Factory)
                 ->withServiceAccount(storage_path(env('FIREBASE_CREDENTIALS')))
                ->withProjectId(env('FIREBASE_PROJECT_ID'));

            return $factory->createFirestore();
        });
    }
}
