<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sinistre;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function stats()
    {
        $total     = Sinistre::count();
        $nouveau   = Sinistre::where('statut', 'nouveau')->count();
        $en_cours  = Sinistre::where('statut', 'en_cours')->count();
        $cloture   = Sinistre::where('statut', 'cloture')->count();
        $rouge     = Sinistre::where('gravite', 'rouge')->count();
        $orange    = Sinistre::where('gravite', 'orange')->count();
        $jaune     = Sinistre::where('gravite', 'jaune')->count();

        // Répartition par type
        $parType = Sinistre::with('typeSinistre')
            ->selectRaw('type_sinistre_id, count(*) as total')
            ->groupBy('type_sinistre_id')
            ->get()
            ->map(function ($item) {
                return [
                    'type'  => $item->typeSinistre->nom ?? 'Inconnu',
                    'total' => $item->total,
                ];
            });

        // Évolution sur les 30 derniers jours
        $evolution = Sinistre::selectRaw('DATE(created_at) as date, count(*) as total')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'total'     => $total,
            'statuts'   => [
                'nouveau'  => $nouveau,
                'en_cours' => $en_cours,
                'cloture'  => $cloture,
            ],
            'gravites'  => [
                'rouge'  => $rouge,
                'orange' => $orange,
                'jaune'  => $jaune,
            ],
            'par_type'  => $parType,
            'evolution' => $evolution,
        ]);
    }

    // Liste des sinistres pour la carte
    public function carte()
    {
        $sinistres = Sinistre::with('typeSinistre')
            ->select('id', 'reference', 'latitude', 'longitude', 'gravite', 'statut', 'type_sinistre_id', 'created_at')
            ->latest()
            ->get();

        return response()->json($sinistres);
    }
}