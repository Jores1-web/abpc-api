<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TypeSinistre;

class TypeSinistreSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'Incendie',
            'Inondation',
            'Accident de circulation',
            'Effondrement',
            'Explosion de gaz',
            'Noyade',
            'Autre',
        ];

        foreach ($types as $type) {
            TypeSinistre::firstOrCreate(['nom' => $type]);
        }
    }
}