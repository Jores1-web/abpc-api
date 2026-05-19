<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    protected $fillable = [
        'sinistre_id',
        'chemin',
        'nom_original',
        'mime_type',
        'taille_ko',
    ];

    protected $appends = ['url'];

    public function sinistre(): BelongsTo
    {
        return $this->belongsTo(Sinistre::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::url($this->chemin);
    }
}