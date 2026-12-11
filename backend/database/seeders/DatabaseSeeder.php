<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([CategorieVehiculeSeeder::class]);
        $this->call([ServiceSeeder::class]);
        $this->call([HoraireOuverteSeeder::class]);
        $this->call([ParametreSeeder::class]);
        $this->call([FermetureExceptionnelleSeeder::class]);
        $this->call([UtilisateurSeeder::class]);
        $this->call([VehiculeSeeder::class]);
        $this->call([FournisseurSeeder::class]);
        $this->call([PieceSeeder::class]);
    }
}
