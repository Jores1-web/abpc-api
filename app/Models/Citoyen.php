<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Citoyen extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'citoyens';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'contact',
        'actif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'actif'    => 'boolean',
    ];

    public function sinistres(): HasMany
    {
        return $this->hasMany(Sinistre::class);
    }
}