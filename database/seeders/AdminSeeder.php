<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@abpc.bj'],
            [
                'nom'      => 'ABPC',
                'prenom'   => 'Administrateur',
                'email'    => 'admin@abpc.bj',
                'password' => Hash::make('abpc2026'),
            ]
        );
    }
}