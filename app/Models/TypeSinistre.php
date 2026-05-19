<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeSinistre extends Model
{
    public $timestamps = false;

    protected $table = 'types_sinistres';

    protected $fillable = ['nom'];

    public function sinistres(): HasMany
    {
        return $this->hasMany(Sinistre::class, 'type_sinistre_id');
    }
}