<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sinistre;
use App\Models\Photo;
use App\Models\HistoriqueStatut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SinistreController extends Controller
{
    // Liste des sinistres (admin)
    public function index(Request $request)
    {
        $query = Sinistre::with(['typeSinistre', 'photos', 'citoyen', 'admin'])
            ->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('gravite')) {
            $query->where('gravite', $request->gravite);
        }

        if ($request->filled('type_sinistre_id')) {
            $query->where('type_sinistre_id', $request->type_sinistre_id);
        }

        return response()->json($query->paginate(15));
    }

    // Créer un signalement (citoyen connecté ou anonyme)
    public function store(Request $request)
    {
        $request->validate([
            'type_sinistre_id' => 'required|exists:types_sinistres,id',
            'description'      => 'required|string|min:10',
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'adresse'          => 'nullable|string|max:255',
            'gravite'          => 'required|in:jaune,orange,rouge',
            'nom_citoyen'      => 'required_without:citoyen_id|string|max:100',
            'prenom_citoyen'   => 'required_without:citoyen_id|string|max:100',
            'contact_citoyen'  => 'required_without:citoyen_id|string|max:30',
            'photos.*'         => 'nullable|image|max:5120',
        ]);

        // Citoyen connecté ou anonyme
        $citoyen = $request->user('citoyen');

        $sinistre = Sinistre::create([
            'type_sinistre_id' => $request->type_sinistre_id,
            'citoyen_id'       => $citoyen?->id,
            'nom_citoyen'      => $citoyen ? $citoyen->nom      : $request->nom_citoyen,
            'prenom_citoyen'   => $citoyen ? $citoyen->prenom   : $request->prenom_citoyen,
            'contact_citoyen'  => $citoyen ? $citoyen->contact  : $request->contact_citoyen,
            'description'      => $request->description,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'adresse'          => $request->adresse,
            'gravite'          => $request->gravite,
            'statut'           => 'nouveau',
        ]);

        // Upload des photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $chemin = $file->store('sinistres/photos', 'public');
                Photo::create([
                    'sinistre_id'  => $sinistre->id,
                    'chemin'       => $chemin,
                    'nom_original' => $file->getClientOriginalName(),
                    'mime_type'    => $file->getMimeType(),
                    'taille_ko'    => round($file->getSize() / 1024),
                ]);
            }
        }

        return response()->json([
            'message'   => 'Signalement créé avec succès.',
            'reference' => $sinistre->reference,
            'sinistre'  => $sinistre->load(['typeSinistre', 'photos']),
        ], 201);
    }

    // Détail d'un sinistre
    public function show(Sinistre $sinistre)
    {
        return response()->json(
            $sinistre->load(['typeSinistre', 'photos', 'citoyen', 'admin', 'historiques.admin'])
        );
    }

    // Mettre à jour le statut (admin)
    public function updateStatut(Request $request, Sinistre $sinistre)
    {
        $request->validate([
            'statut'      => 'required|in:nouveau,en_cours,cloture',
            'commentaire' => 'nullable|string',
        ]);

        $ancienStatut = $sinistre->statut;

        $sinistre->update([
            'statut'    => $request->statut,
            'admin_id'  => $request->user()->id,
            'traite_le' => $request->statut === 'cloture' ? now() : $sinistre->traite_le,
        ]);

        // Enregistrer dans l'historique
        HistoriqueStatut::create([
            'sinistre_id'   => $sinistre->id,
            'admin_id'      => $request->user()->id,
            'ancien_statut' => $ancienStatut,
            'nouveau_statut'=> $request->statut,
            'commentaire'   => $request->commentaire,
        ]);

        return response()->json([
            'message'  => 'Statut mis à jour avec succès.',
            'sinistre' => $sinistre->load(['typeSinistre', 'photos', 'historiques.admin']),
        ]);
    }

    // Signalements du citoyen connecté
    public function mesSinistres(Request $request)
    {
        $sinistres = Sinistre::with(['typeSinistre', 'photos'])
            ->where('citoyen_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($sinistres);
    }
}