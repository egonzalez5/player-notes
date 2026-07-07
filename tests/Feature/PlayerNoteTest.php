<?php

namespace Tests\Feature;

use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PlayerNoteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::firstOrCreate(['name' => 'player-notes.create']);
        Permission::firstOrCreate(['name' => 'player-notes.view']);
    }

    public function test_support_agent_can_create_a_note_for_a_player(): void
    {
        $support = User::factory()->supportAgent()->create();
        $player = User::factory()->create();

        $this->actingAs($support);

        $component = Volt::test('players.player-notes', ['player' => $player])
            ->set('content', 'Player requested a withdrawal review.')
            ->call('addNote');

        $component->assertHasNoErrors();

        $this->assertDatabaseHas('player_notes', [
            'player_id' => $player->id,
            'author_id' => $support->id,
            'content' => 'Player requested a withdrawal review.',
        ]);
    }

    public function test_note_content_is_required(): void
    {
        $support = User::factory()->supportAgent()->create();
        $player = User::factory()->create();

        $this->actingAs($support);

        Volt::test('players.player-notes', ['player' => $player])
            ->set('content', '')
            ->call('addNote')
            ->assertHasErrors(['content' => 'required']);
    }

    public function test_note_content_cannot_exceed_the_max_length(): void
    {
        $support = User::factory()->supportAgent()->create();
        $player = User::factory()->create();

        $this->actingAs($support);

        Volt::test('players.player-notes', ['player' => $player])
            ->set('content', str_repeat('a', 301))
            ->call('addNote')
            ->assertHasErrors(['content' => 'max']);
    }

    public function test_a_player_without_the_support_role_cannot_create_a_note(): void
    {
        $player = User::factory()->create();
        $otherPlayer = User::factory()->create();

        $this->actingAs($player);

        Volt::test('players.player-notes', ['player' => $otherPlayer])
            ->set('content', 'Trying to sneak in a note.')
            ->call('addNote')
            ->assertForbidden();

        $this->assertDatabaseCount('player_notes', 0);
    }

    public function test_a_read_only_support_agent_cannot_create_a_note(): void
    {
        $readOnlyAgent = User::factory()->supportAgentReadOnly()->create();
        $player = User::factory()->create();

        $this->actingAs($readOnlyAgent);

        Volt::test('players.player-notes', ['player' => $player])
            ->set('content', 'Trying to add a note without permission.')
            ->call('addNote')
            ->assertForbidden();

        $this->assertDatabaseCount('player_notes', 0);
    }

    public function test_notes_are_listed_for_the_player(): void
    {
        $support = User::factory()->supportAgent()->create();
        $player = User::factory()->create();

        $note = PlayerNote::factory()->create([
            'player_id' => $player->id,
            'author_id' => $support->id,
            'content' => 'Existing note.',
        ]);

        $this->actingAs($support);

        Volt::test('players.player-notes', ['player' => $player])
            ->assertSee($note->content)
            ->assertSee($support->name);
    }
}
