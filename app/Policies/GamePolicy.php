<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

/**
 * Qui a le droit de gérer les jeux ? Seuls les administrateurs.
 * Laravel trouve cette classe tout seul grâce à son nom (Game → GamePolicy).
 */
class GamePolicy
{
    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Game $game): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Game $game): bool
    {
        return $user->is_admin;
    }
}
