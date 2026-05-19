<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Citoyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    // ── Liste tous les utilisateurs ──────────────────────────
    public function index()
    {
        $admins = Admin::select('id','nom','prenom','email','derniere_connexion','created_at')
            ->get()
            ->map(fn($a) => [...$a->toArray(), 'role' => 'admin', 'actif' => true]);

        $citoyens = Citoyen::select('id','nom','prenom','email','contact','actif','created_at')
            ->get()
            ->map(fn($c) => [...$c->toArray(), 'role' => 'citoyen']);

        return response()->json([
            'admins'   => $admins,
            'citoyens' => $citoyens,
        ]);
    }

    // ── Créer un admin ───────────────────────────────────────
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8',
        ]);

        $admin = Admin::create([
            'nom'      => $request->nom,
            'prenom'   => $request->prenom,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Administrateur créé.', 'admin' => $admin], 201);
    }

    // ── Modifier un utilisateur ──────────────────────────────
    public function updateAdmin(Request $request, Admin $admin)
    {
        $request->validate([
            'nom'      => 'sometimes|string|max:100',
            'prenom'   => 'sometimes|string|max:100',
            'email'    => 'sometimes|email|unique:admins,email,'.$admin->id,
            'password' => 'sometimes|string|min:8',
        ]);

        $data = $request->only(['nom', 'prenom', 'email']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return response()->json(['message' => 'Administrateur modifié.', 'admin' => $admin]);
    }

    // ── Activer / Désactiver un citoyen ─────────────────────
    public function toggleCitoyen(Citoyen $citoyen)
    {
        $citoyen->update(['actif' => !$citoyen->actif]);

        return response()->json([
            'message' => $citoyen->actif ? 'Compte activé.' : 'Compte désactivé.',
            'citoyen' => $citoyen,
        ]);
    }

    // ── Supprimer un admin ───────────────────────────────────
    public function destroyAdmin(Admin $admin)
    {
        $admin->delete();
        return response()->json(['message' => 'Administrateur supprimé.']);
    }

    // ── Supprimer un citoyen ─────────────────────────────────
    public function destroyCitoyen(Citoyen $citoyen)
    {
        $citoyen->delete();
        return response()->json(['message' => 'Citoyen supprimé.']);
    }
}