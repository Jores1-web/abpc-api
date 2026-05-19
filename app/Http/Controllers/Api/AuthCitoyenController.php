<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Citoyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthCitoyenController extends Controller
{
    // Inscription citoyen
    public function register(Request $request)
    {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:citoyens,email',
            'password' => 'required|string|min:8|confirmed',
            'contact'  => 'required|string|max:30',
        ]);

        $citoyen = Citoyen::create([
            'nom'      => $request->nom,
            'prenom'   => $request->prenom,
            'email'    => $request->email,
            'password' => $request->password,
            'contact'  => $request->contact,
        ]);

        $token = $citoyen->createToken('citoyen-token', ['role:citoyen'])->plainTextToken;

        return response()->json([
            'message' => 'Inscription réussie.',
            'token'   => $token,
            'citoyen' => [
                'id'     => $citoyen->id,
                'nom'    => $citoyen->nom,
                'prenom' => $citoyen->prenom,
                'email'  => $citoyen->email,
                'contact'=> $citoyen->contact,
            ]
        ], 201);
    }

    // Connexion citoyen
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $citoyen = Citoyen::where('email', $request->email)->first();

        if (!$citoyen || !Hash::check($request->password, $citoyen->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.'
            ], 401);
        }

        $token = $citoyen->createToken('citoyen-token', ['role:citoyen'])->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'token'   => $token,
            'citoyen' => [
                'id'     => $citoyen->id,
                'nom'    => $citoyen->nom,
                'prenom' => $citoyen->prenom,
                'email'  => $citoyen->email,
                'contact'=> $citoyen->contact,
            ]
        ]);
    }

    // Déconnexion citoyen
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.'
        ]);
    }

    // Profil citoyen connecté
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}