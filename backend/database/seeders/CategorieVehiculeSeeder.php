<?php

namespace Database\Seeders;

use App\Models\CategorieVehicule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieVehiculeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nom_categorie' => 'Citadine', 'description' => 'Petites voitures urbaines'],
            ['nom_categorie' => 'Berline', 'description' => 'Voiture routieres a coffre separé'],
            ['nom_categorie' => 'SUV', 'description' => 'Voiture surelevés et 4x4'],
            ['nom_categorie' => 'Autres', 'description' => 'Autres types de vehicules'],
        ];
        foreach ($categories as $categorie)
            {
                CategorieVehicule::firstOrCreate(
                    ['nom_categorie' => $categorie['nom_categorie']],
                    ['description' => $categorie['description']],
                );
            }
    }
}
