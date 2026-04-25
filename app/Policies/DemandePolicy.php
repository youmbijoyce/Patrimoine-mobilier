<?php

namespace App\Policies;

use App\Models\Demande;
use App\Models\User;

class DemandePolicy
{
    public function traiter(User $user, Demande $demande): bool
    {
        return match ($demande->etat_demande) {
            'EN_COURS_RS'  => $user->isRS(),
            'EN_COURS_CM'  => $user->isCM(),
            'EN_COURS_DAG' => $user->isDAG(),
            default        => false,
        };
    }

    public function create(User $user): bool
    {
        return $user->isDetenteur() || $user->isRS();
    }
}
