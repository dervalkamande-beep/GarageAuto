<?php

namespace Database\Seeders;

use App\Models\HoraireOuverture;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HoraireOuverteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $horaires = [
            ['jour_semaine' => '1', 'heure_ouverture' => '8:00', 'heure_fermeture' => '18:00', 'pause_debut' => '13:00', 'pause_fin' => '14:00', 'duree_creneau' => '60', 'capacite_par_creneau' => '3', 'date_effet' => '2027-23-01'],
            ['jour_semaine' => '2', 'heure_ouverture' => '8:00', 'heure_fermeture' => '18:00', 'pause_debut' => '13:00', 'pause_fin' => '14:00', 'duree_creneau' => '60', 'capacite_par_creneau' => '3', 'date_effet' => '2027-23-01'],
            ['jour_semaine' => '3', 'heure_ouverture' => '8:00', 'heure_fermeture' => '18:00', 'pause_debut' => '13:00', 'pause_fin' => '14:00', 'duree_creneau' => '60', 'capacite_par_creneau' => '3', 'date_effet' => '2027-23-01'],
            ['jour_semaine' => '4', 'heure_ouverture' => '8:00', 'heure_fermeture' => '18:00', 'pause_debut' => '13:00', 'pause_fin' => '14:00', 'duree_creneau' => '60', 'capacite_par_creneau' => '3', 'date_effet' => '2027-23-01'],
            ['jour_semaine' => '5', 'heure_ouverture' => '8:00', 'heure_fermeture' => '18:00', 'pause_debut' => '13:00', 'pause_fin' => '14:00', 'duree_creneau' => '60', 'capacite_par_creneau' => '3', 'date_effet' => '2027-23-01'],
            ['jour_semaine' => '6', 'heure_ouverture' => '8:00', 'heure_fermeture' => '14:00', 'duree_creneau' => '60', 'capacite_par_creneau' => '3', 'date_effet' => '2027-23-01'],
        ];

        foreach ($horaires as $horaire)
            {
                 HoraireOuverture::firstOrCreate(
                    ['jour_semaine' => $horaire['jour_semaine']],
                    [
                     'heure_ouverture' => $horaire['heure_ouverture'],
                     'heure_fermeture' => $horaire['heure_fermeture'],
                     'pause_debut' => $horaire['pause_debut'] ?? null,
                     'pause_fin' => $horaire['pause_fin'] ?? null,
                     'duree_creneau' => $horaire['duree_creneau'],
                     'capacite_par_creneau' => $horaire['capacite_par_creneau'],
                     'date_effet' => $horaire['date_effet'],
                     ],
                );
            }
    }
}
