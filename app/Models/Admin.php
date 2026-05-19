<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'admins';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'derniere_connexion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'derniere_connexion' => 'datetime',
        'password'           => 'hashed',
    ];

    public function sinistres(): HasMany
    {
        return $this->hasMany(Sinistre::class);
    }

    public function historiques(): HasMany
    {
        return $this->hasMany(HistoriqueStatut::class);
    }
}