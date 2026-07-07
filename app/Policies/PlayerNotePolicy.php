<?php

namespace App\Policies;

use App\Models\User;

class PlayerNotePolicy
{
    /**
     * Determine whether the user can create player notes.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('player-notes.create');
    }
}
