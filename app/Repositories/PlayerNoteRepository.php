<?php

namespace App\Repositories;

use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PlayerNoteRepository implements PlayerNoteRepositoryInterface
{
    public function getForPlayer(User $player): Collection
    {
        return $player->playerNotes()
            ->with('author')
            ->latest()
            ->get();
    }

    public function create(User $player, User $author, string $content): PlayerNote
    {
        return $player->playerNotes()->create([
            'author_id' => $author->id,
            'content' => $content,
        ]);
    }
}
