<?php

namespace App\Policies;

use App\Models\Materiel;
use App\Models\User;

class MaterielPolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, Materiel $materiel): bool { return true; }

    public function create(User $user): bool
    {
        return $user->isCM();
    }

    public function update(User $user, Materiel $materiel): bool
    {
        return $user->isCM() && $materiel->statut_mat !== 'affecté';
    }

    public function affecter(User $user, Materiel $materiel): bool
    {
        return $user->isCM() || $user->isSDM();
    }

    public function sortie(User $user, Materiel $materiel): bool
    {
        return $user->isCM() || $user->isSDM();
    }

    public function changerEtat(User $user, Materiel $materiel): bool
    {
        return $user->isSDM();
    }
}
