<?php

namespace App\Policies;

use App\Models\Intervention;
use App\Models\User;

class InterventionPolicy
{
    public function create(User $user): bool { return $user->isSDM() || $user->isCM(); }
    public function update(User $user, Intervention $intervention): bool { return $user->isSDM(); }
}
