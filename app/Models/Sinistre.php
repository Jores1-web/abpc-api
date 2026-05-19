<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sinistre extends Model
{
    protected $fillable = [
        'reference',
        'citoyen_id',
        'admin_id',
        'type_sinistre_id',
        'nom_citoyen',
        'prenom_citoyen',
        'contact_citoyen',
        'description',
        'latitude',
        'longitude',
        'adresse',
        'gravite',
        'statut',
        'traite_le',
    ];

    protected $casts = [
        'latitude'   => 'float',
        'longitude'  => 'float',
        'traite_le'  => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Sinistre $sinistre) {
            $count = self::count() + 1;
            $annee = now()->year;
            $sinistre->reference = 'SIN-' . $annee . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        });
    }

    public function citoyen(): BelongsTo
    {
        return $this->belongsTo(Citoyen::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function typeSinistre(): BelongsTo
    {
        return $this->belongsTo(TypeSinistre::class, 'type_sinistre_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function historiques(): HasMany
    {
        return $this->hasMany(HistoriqueStatut::class);
    }

    public function scopeParStatut($query, string $statut)
    {
        return $query->where('statut', $statut);
    }

    public function scopeParGravite($query, string $gravite)
    {
        return $query->where('gravite', $gravite);
    }

    public function scopeActifs($query)
    {
        return $query->whereIn('statut', ['nouveau', 'en_cours']);
    }
}