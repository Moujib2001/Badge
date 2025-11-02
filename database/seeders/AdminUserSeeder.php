<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur admin par défaut
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@evenement.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('✓ Utilisateur admin créé avec succès!');
        $this->command->info('Email: admin@evenement.com');
        $this->command->info('Mot de passe: password123');
    }
}