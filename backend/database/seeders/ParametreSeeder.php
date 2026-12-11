<?php

namespace Database\Seeders;

use App\Models\Parametre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParametreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parametres = [
            [
                'cle' => 'taux_tva',
                'valeur_reglage' => '19.25',
                'description' => 'TVA en pourcentage',
            ],
            [
                'cle' => 'delais_devis_jour',
                'valeur_reglage' => '24',
                'description' => 'duree de validation de devis',
            ],
            [
                'cle' => 'delais_annulation_heure',
                'valeur_reglage' => '24',
                'description' => 'delais minimum pour annuler un rendez vous',
            ],

        ];
        foreach ( $parametres as $parametre)
            {
                 Parametre::firstOrCreate(
                    ['cle' => $parametre['cle']],
                    [
                     'valeur_reglage' => $parametre['valeur_reglage'],
                     'description' => $parametre['description'],
                     ],
                );
            }
    }
}
