<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services =[
            ['nom_service' => 'Vidange',
             'description' => 'Vidange moteur et remplacement du filtre a huile',
             'prix_indicatif' => 25000,
             'duree_estimee_min' => 45],
             ['nom_service' => 'Freins',
             'description' => 'Controlle et remplacement des plaquettes',
             'prix_indicatif' => 35000,
             'duree_estimee_min' => 90],
             ['nom_service' => 'Diagnostic electronique',
             'description' => 'Lecture des codes defaut et controle general',
             'prix_indicatif' => 15000,
             'duree_estimee_min' => 60],
             ['nom_service' => 'Pneumatique',
             'description' => 'Montage, equilibrage et parallelisme',
             'prix_indicatif' => 20000,
             'duree_estimee_min' => 60],
             ['nom_service' => 'Climatisation',
             'description' => 'Controle et recharge de gaz',
             'prix_indicatif' => 30000,
             'duree_estimee_min' => 75],
             ['nom_service' => 'Revision complete',
             'description' => 'Entretien complete selon le carnet du constructeur',
             'prix_indicatif' => 80000,
             'duree_estimee_min' => 180],
        ];
        foreach ($services as $service)
            {
                Service::firstOrCreate(
                    ['nom_service' => $service['nom_service']],
                    [
                     'description' => $service['description'],
                     'prix_indicatif' => $service['prix_indicatif'],
                     'duree_estimee_min' => $service['duree_estimee_min'],
                     'actif' => true],
                );
            }
    }
}
