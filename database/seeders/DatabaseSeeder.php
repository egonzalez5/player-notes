<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleAndPermissionSeeder::class);

        for ($i = 1; $i <= 3; $i++) {
            User::factory()->supportAgent()->create([
                'name' => "Agente de Soporte {$i}",
                'email' => "agent{$i}@player-notes.test",
            ]);
        }

        User::factory()->supportAgentReadOnly()->create([
            'name' => 'Agente de Soporte (Solo Lectura)',
            'email' => 'agent.readonly@player-notes.test',
        ]);

        $players = [
            ['name' => 'Juan Pérez', 'email' => 'juan.perez@player-notes.test'],
            ['name' => 'María González', 'email' => 'maria.gonzalez@player-notes.test'],
            ['name' => 'Carlos Rodríguez', 'email' => 'carlos.rodriguez@player-notes.test'],
            ['name' => 'Ana Martínez', 'email' => 'ana.martinez@player-notes.test'],
            ['name' => 'Luis Fernández', 'email' => 'luis.fernandez@player-notes.test'],
            ['name' => 'Sofía Ramírez', 'email' => 'sofia.ramirez@player-notes.test'],
            ['name' => 'Diego Torres', 'email' => 'diego.torres@player-notes.test'],
        ];

        foreach ($players as $data) {
            $player = User::factory()->create([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $player->assignRole('player');
        }
    }
}
