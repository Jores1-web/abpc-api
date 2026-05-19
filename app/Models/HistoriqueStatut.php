<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueStatut extends Model
{
    protected $table = 'historique_statuts';

    protected $fillable = [
        'sinistre_id',
        'admin_id',
        'ancien_statut',
        'nouveau_statut',
        'commentaire',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function sinistre(): BelongsTo
    {
        return $this->belongsTo(Sinistre::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}