<?php

namespace Database\Seeders;

use App\Models\FermetureExceptionnelle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FermetureExceptionnelleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fermetures = [
            [
                'date_debut' => '2026-12-25',
                'date_fin' => '2026-12-25',
                'motif' => 'Noel',
            ],
            [
                'date_debut' => '2027-01-01',
                'date_fin' => '20207-01-01',
                'motif' => 'jour du nouvel an',
            ],
            [
                'date_debut' => '2027-06-1',
                'date_fin' => '2027-06-1',
                'motif' => 'fete du travail',
            ],
        ];
        foreach ( $fermetures as $fermeture)
            {
                 FermetureExceptionnelle::firstOrCreate(

                    [
                        'date_debut' => $fermeture['date_debut'],
                    ],
                    [
                        'date_fin' => $fermeture['date_fin'],
                        'motif' => $fermeture['motif'],
                    ]
                 );
            }
    }
}
