<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Historial de Notas de Jugador') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Jugador') }}: {{ $player->name }}
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-4 sm:p-8 shadow sm:rounded-lg">
                <livewire:players.player-notes :player="$player" />
            </div>
        </div>
    </div>
</x-app-layout>
