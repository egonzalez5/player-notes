<?php

namespace App\Repositories\Contracts;

use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface PlayerNoteRepositoryInterface
{
    /**
     * Get all notes written about the given player, most recent first.
     *
     * @return Collection<int, PlayerNote>
     */
    public function getForPlayer(User $player): Collection;

    /**
     * Create a new note about a player, written by a support agent.
     */
    public function create(User $player, User $author, string $content): PlayerNote;
}
