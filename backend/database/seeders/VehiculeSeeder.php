<?php

namespace Database\Seeders;

use App\Models\CategorieVehicule;
use App\Models\Utilisateur;
use App\Models\Vehicule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehiculeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user1 = Utilisateur::where('email', 'riboku@gmail.com')->first();
        $user2 = Utilisateur::where('email', 'oki@gmail.com')->first();
        $user3 = Utilisateur::where('email', 'zaraki@gmail.com')->first();

        $cat1 = CategorieVehicule::where('nom_categorie', 'Berline')->first();
        $cat2 = CategorieVehicule::where('nom_categorie', 'Citadine')->first();
        $cat3 = CategorieVehicule::where('nom_categorie', 'SUV')->first();

        $vehicules =
        [
            [
                'marque' => 'Toyota',
                'modele' => 'Corolla',
                'immatriculation' => 'LT 123 AC',
                'carburant' => 'essence',
                'annee_mise_circulation' => '2013',
                'kilometrage' => '67000',
                'id_utilisateur' => $user1->id_utilisateur ,
                'id_categorie' => $cat1->id_categorie ,
            ],
            [
                'marque' => 'Toyota',
                'modele' => 'RAV4',
                'immatriculation' => 'CE 124 AS',
                'carburant' => 'diesel',
                'annee_mise_circulation' => '2011',
                'kilometrage' => '55000',
                'id_utilisateur' => $user2->id_utilisateur ,
                'id_categorie' => $cat3->id_categorie ,
            ],
            [
                'marque' => 'Toyota',
                'modele' => 'Yaris',
                'immatriculation' => 'CE 456 ER',
                'carburant' => 'essence',
                'annee_mise_circulation' => '2010',
                'kilometrage' => '45000',
                'id_utilisateur' => $user3->id_utilisateur ,
                'id_categorie' => $cat2->id_categorie ,
            ],
        ];
        foreach ($vehicules as $vehicule)
            {
                Vehicule::firstOrCreate(
                    ['immatriculation' => $vehicule['immatriculation']],
                    [
                        'marque' => $vehicule['marque'],
                        'modele' => $vehicule['modele'],
                        'carburant' => $vehicule['carburant'],
                        'annee_mise_circulation' => $vehicule['annee_mise_circulation'],
                        'kilometrage' => $vehicule['kilometrage'],
                        'id_utilisateur' => $vehicule['id_utilisateur'],
                        'id_categorie' => $vehicule['id_categorie'],
                        'enregistrer_par' => $vehicule['enregistrer_par'] ?? null,

                    ],
                );
            }



    }
}
