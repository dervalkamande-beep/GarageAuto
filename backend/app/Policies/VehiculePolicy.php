<?php

namespace App\Policies;


use App\Models\Utilisateur;
use App\Models\Vehicule;


class VehiculePolicy
{

    /**
     * Determine whether the user can view the model.
     */
    public function view(Utilisateur $user, Vehicule $vehicule): bool
    {
        return $this->estProprietaireOuPersonnel($user, $vehicule);
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(Utilisateur $user, Vehicule $vehicule): bool
    {
        return $this->estProprietaireOuPersonnel($user, $vehicule);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Utilisateur $user, Vehicule $vehicule): bool
    {
        return $this->estProprietaireOuPersonnel($user, $vehicule);
    }
    private function estProprietaireOuPersonnel(Utilisateur $user, Vehicule $vehicule)
    {
        return $user->id_utilisateur === $vehicule->id_utilisateur || in_array($user->role, ['gerant', 'receptionnaire']);
    }
}
