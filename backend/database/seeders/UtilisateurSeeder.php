<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UtilisateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $utilisateurs =
        [
            ['nom' => 'KISHOMOTO', 'prenom' => 'Masashi', 'email' => 'gerant@gmail.com', 'telephone' => '+237677000001', 'mot_de_passe' => 'The Lion', 'role' => 'gerant', 'statut' => 'actif', 'langue' => 'fr'],
            ['nom' => 'KUBO', 'prenom' => 'Tite', 'email' => 'receptionnaire@gmail.com', 'telephone' => '+237677000002', 'mot_de_passe' => 'The Lion', 'role' => 'receptionnaire', 'statut' => 'actif', 'langue' => 'fr'],
            ['nom' => 'KUROSAKI', 'prenom' => 'Ichigo', 'email' => 'kurusaki@gmail.com', 'telephone' => '+237677000003', 'mot_de_passe' => 'The Lion', 'role' => 'mecanicien', 'statut' => 'actif', 'langue' => 'fr'],
            ['nom' => 'UCHIWA', 'prenom' => 'Itachi', 'email' => 'itachi@gmail.com', 'telephone' => '+237677000004', 'mot_de_passe' => 'The Lion', 'role' => 'mecanicien', 'statut' => 'actif', 'langue' => 'fr'],
            ['nom' => 'ZHAO', 'prenom' => 'riboku', 'email' => 'riboku@gmail.com', 'telephone' => '+237677000005', 'mot_de_passe' => 'The Lion', 'role' => 'client', 'statut' => 'actif', 'langue' => 'fr'],
            ['nom' => 'QIN', 'prenom' => 'oki', 'email' => 'oki@gmail.com', 'telephone' => '+237677000006', 'mot_de_passe' => 'The Lion', 'role' => 'client', 'statut' => 'actif', 'langue' => 'fr'],
            ['nom' => 'KENPASHI', 'prenom' => 'zaraki', 'email' => 'zaraki@gmail.com', 'telephone' => '+237677000007', 'mot_de_passe' => 'The Lion', 'role' => 'client', 'statut' => 'actif', 'langue' => 'fr'],
        ];
        foreach ( $utilisateurs as $utilisateur)
            {
                 Utilisateur::firstOrCreate(

                    [
                        'nom' => $utilisateur['nom'],
                    ],
                    [
                        'prenom' => $utilisateur['prenom'],
                        'email' => $utilisateur['email'],
                        'telephone' => $utilisateur['telephone'],
                        'adresse' => $utilisateur['adresse'] ?? null,
                        'mot_de_passe' => $utilisateur['mot_de_passe'],
                        'role' => $utilisateur['role'] ,
                        'statut' => $utilisateur['statut'] ,
                        'langue' => $utilisateur['langue'] ,
                        'photo_chemin' => $utilisateur['photo_chemin'] ?? null ,
                        'preference_notification' => $utilisateur['preference_notification'] ?? null ,
                    ]
                 );
            }
    }
}
