<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Exemple Oracle : table ADMIN (valeurs par défaut)
        $admin = DB::table('admins')->where('email', $request->email)->first();

        // Pour tester sans base Oracle, on peut mettre un utilisateur par défaut :
        if (!$admin) {
            $defaultAdmin = (object)[
                'email' => 'admin@example.com',
                'name' => 'SuperAdmin',
                'password' => Hash::make('admin123')
            ];
            $admin = $defaultAdmin;
        }

        if (!Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect'], 401);
        }

        return response()->json([
            'message' => 'Connexion réussie',
            'admin' => [
                'name' => $admin->name,
                'email' => $admin->email
            ]
        ]);
    }
}
