<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthAdminController extends Controller
{
    // Connexion admin
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.'
            ], 401);
        }

        // Mettre à jour la dernière connexion
        $admin->update(['derniere_connexion' => now()]);

        // Créer le token Sanctum
        $token = $admin->createToken('admin-token', ['role:admin'])->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'token'   => $token,
            'admin'   => [
                'id'     => $admin->id,
                'nom'    => $admin->nom,
                'prenom' => $admin->prenom,
                'email'  => $admin->email,
            ]
        ]);
    }

    // Déconnexion admin
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.'
        ]);
    }

    // Profil admin connecté
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    // Modifier son propre profil
public function updateProfil(Request $request)
{
    $admin = $request->user();

    $request->validate([
        'nom'              => 'sometimes|string|max:100',
        'prenom'           => 'sometimes|string|max:100',
        'email'            => 'sometimes|email|unique:admins,email,'.$admin->id,
        'password_actuel'  => 'required_with:password|string',
        'password'         => 'sometimes|string|min:8|confirmed',
    ]);

    // Vérifier le mot de passe actuel si changement
    if ($request->filled('password')) {
        if (!Hash::check($request->password_actuel, $admin->password)) {
            return response()->json([
                'errors' => ['password_actuel' => ['Mot de passe actuel incorrect.']]
            ], 422);
        }
    }

    $data = $request->only(['nom', 'prenom', 'email']);
    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    $admin->update($data);

    return response()->json([
        'message' => 'Profil mis à jour avec succès.',
        'admin'   => [
            'id'     => $admin->id,
            'nom'    => $admin->nom,
            'prenom' => $admin->prenom,
            'email'  => $admin->email,
        ]
    ]);
}
}