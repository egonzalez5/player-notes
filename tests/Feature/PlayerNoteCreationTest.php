<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class PlayerNoteCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_support_agent_can_create_a_note_and_it_is_persisted(): void
    {
        // Arrange
        $supportAgent = User::factory()->supportAgent()->create();
        $player = User::factory()->create();

        // Act
        $this->actingAs($supportAgent);

        Volt::test('players.player-notes', ['player' => $player])
            ->set('content', 'Nota de prueba sobre el jugador.')
            ->call('addNote');

        // Assert
        $this->assertDatabaseHas('player_notes', [
            'player_id' => $player->id,
            'author_id' => $supportAgent->id,
            'content' => 'Nota de prueba sobre el jugador.',
        ]);

        $this->assertDatabaseCount('player_notes', 1);
    }
}
