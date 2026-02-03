<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;

class FirebaseAuthService
{
    protected Auth $auth;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(storage_path(env('FIREBASE_CREDENTIALS')))
            ->withProjectId(env('FIREBASE_PROJECT_ID'));

        $this->auth = $factory->createAuth();
    }

    /**
     * 🔥 Lister les utilisateurs Firebase Auth
     */
    public function listUsers(int $maxResults = 100): array
    {
        $users = [];

        foreach ($this->auth->listUsers($maxResults) as $user) {
            $users[] = [
                'uid' => $user->uid,
                'email' => $user->email,
                'displayName' => $user->displayName,
                'phoneNumber' => $user->phoneNumber,
                'disabled' => $user->disabled,
                'createdAt' => $user->metadata->createdAt?->format('Y-m-d H:i:s'),
            ];
        }

        return $users;
    }

    public function countUsers(): int
{
    $count = 0;
    $page = $this->auth->listUsers(1000); // limite max par page

    foreach ($page as $user) {
        $count++;
    }
    return $count;
}

}
