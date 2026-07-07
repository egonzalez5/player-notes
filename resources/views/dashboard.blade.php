<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Historial de Notas de Jugador') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Puedes visualizar todos los jugadores y administrar sus notas.') }}
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Nombre') }}</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Correo') }}</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Notas') }}</th>
                                    <th class="px-3 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($players as $player)
                                    <tr>
                                        <td class="px-3 py-2 text-sm font-medium text-gray-900 whitespace-nowrap">{{ $player->name }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-500 whitespace-nowrap">{{ $player->email }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-500 whitespace-nowrap">{{ $player->player_notes_count }}</td>
                                        <td class="px-3 py-2 text-sm text-right whitespace-nowrap">
                                            <a href="{{ route('players.notes', $player) }}" class="text-indigo-600 hover:text-indigo-900" wire:navigate>
                                                {{ __('Ver Notas') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-4 text-sm text-gray-500">{{ __('Todavía no hay jugadores registrados.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
