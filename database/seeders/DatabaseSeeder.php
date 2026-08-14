<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed application database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@pepsc.test',
            ],
            [
                'name' => 'Admin PEPSC',

                'password' =>
                    Hash::make('password123'),

                'role' => 'admin',
            ]
        );


        User::updateOrCreate(
            [
                'email' => 'petugas@pepsc.test',
            ],
            [
                'name' => 'Petugas PEPSC',

                'password' =>
                    Hash::make('password123'),

                'role' => 'petugas',
            ]
        );
    }
}