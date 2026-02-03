<?php

namespace App\Http\Controllers;

use App\Services\FirebaseAuthService;

class FirebaseUserController extends Controller
{
    public function index(FirebaseAuthService $firebaseAuth)
    {
        return response()->json(
            $firebaseAuth->listUsers()
        );
    }
}

