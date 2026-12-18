<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Compte démo annoncé sur la page de connexion (maquette login.html).
        // Le mot de passe est haché automatiquement par le cast « hashed » de User.
        User::factory()->create([
            'name' => 'Joueur démo',
            'email' => 'demo@wishflix.com',
            'password' => 'demo1234',
        ]);

        // Compte administrateur : accès au back-office
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@wishflix.com',
            'password' => 'admin1234',
            'is_admin' => true,
        ]);
    }
}
