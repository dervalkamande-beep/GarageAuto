<?php

namespace Database\Seeders;

use App\Models\Piece;
use App\Models\Fournisseur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PieceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fournisseur1 = Fournisseur::where('nom_fournisseur', 'Auto Douala')->first();
        $fournisseur2 = Fournisseur::where('nom_fournisseur', 'Auto Yaounde')->first();
        $fournisseur3 = Fournisseur::where('nom_fournisseur', 'Auto Ebolowa')->first();

        $pieces =
        [
            ['reference_piece' => 'HF-001', 'nom_piece' => 'filtre a huile', 'prix_achat_piece' => 3500, 'prix_vente_piece' => '6000', 'quantite_stock' => 25, 'seuil_alerte' => 6, 'unite' => 'piece', 'id_fournisseur' => $fournisseur1->id_fournisseur],
            ['reference_piece' => 'MH-005', 'nom_piece' => 'huile moteur ', 'prix_achat_piece' => 8000, 'prix_vente_piece' => '12000', 'quantite_stock' => 40, 'seuil_alerte' => 10, 'unite' => 'litre', 'id_fournisseur' => $fournisseur3->id_fournisseur],
            ['reference_piece' => 'ZK-024', 'nom_piece' => 'disques de freins', 'prix_achat_piece' => 12000, 'prix_vente_piece' => '20000', 'quantite_stock' => 2, 'seuil_alerte' => 4, 'unite' => 'piece', 'id_fournisseur' => $fournisseur2->id_fournisseur],
        ];
        foreach ( $pieces as $piece)
            {
                 Piece::firstOrCreate(
                ['reference_piece' => $piece['reference_piece']],
                [
                    'nom_piece' => $piece['nom_piece'],
                    'categorie_piece' => $piece['categorie_piece'] ?? null,
                    'prix_achat_piece' => $piece['prix_achat_piece'],
                    'prix_vente_piece' => $piece['prix_vente_piece'],
                    'quantite_stock' => $piece['quantite_stock'],
                    'seuil_alerte' => $piece['seuil_alerte'],
                    'unite' => $piece['unite'],
                    'id_fournisseur' => $piece['id_fournisseur'],
                ],
                );
            }
    }
}
