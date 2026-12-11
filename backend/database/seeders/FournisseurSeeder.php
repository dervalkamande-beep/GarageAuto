<?php

namespace Database\Seeders;


use App\Models\Fournisseur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fournisseurs =
        [
            [
                'nom_fournisseur' => 'Auto Douala',
                'telephone' => '+237699000001',
                'email' => 'douala@gmail.com',
                'adresse' => 'Douala, Bonaberi',
                'statut' => 'actif',
            ],
            [
                'nom_fournisseur' => 'Auto Yaounde',
                'telephone' => '+237699000002',
                'email' => 'yaounde@gmail.com',
                'adresse' => 'Yaounde, Mvog mbi',
                'statut' => 'actif',
            ],
            [
                'nom_fournisseur' => 'Auto Ebolowa',
                'telephone' => '+237699000003',
                'email' => 'ebolowa@gmail.com',
                'adresse' => 'Ebolowa, Mekalat',
                'statut' => 'inactif',
            ],
        ];
        foreach ($fournisseurs as $fournisseur)
            {
                Fournisseur::firstOrCreate(

                ['nom_fournisseur' => $fournisseur['nom_fournisseur']],
                [
                    'telephone' =>$fournisseur['telephone'],
                    'email' =>$fournisseur['email'],
                    'adresse' =>$fournisseur['adresse'],
                    'statut' => $fournisseur['statut'],
                ],
                );

            }
    }
}
