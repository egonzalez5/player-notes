<?php

use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;

new class extends Component
{
    public User $player;

    public string $content = '';

    protected function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:300'],
        ];
    }

    protected function messages(): array
    {
        return [
            'content.required' => 'El contenido de la nota es obligatorio.',
            'content.max' => 'El contenido no puede superar los :max caracteres.',
        ];
    }

    #[Computed]
    public function notes()
    {
        return app(PlayerNoteRepositoryInterface::class)->getForPlayer($this->player);
    }

    public function addNote(PlayerNoteRepositoryInterface $repository): void
    {
        $this->authorize('create', PlayerNote::class);

        $validated = $this->validate();

        $repository->create($this->player, Auth::user(), $validated['content']);

        $this->reset('content');

        $this->dispatch('note-created');
    }
}; ?>

<section>
    <header>
        <a
            href="{{ route('dashboard') }}"
            wire:navigate
            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
        >
            &larr; {{ __('Volver') }}
        </a>

        <p class="mt-2 text-sm text-gray-600">
            {{ __('Visible solo para agentes de soporte.') }}
        </p>
    </header>

    @can('create', PlayerNote::class)
        <form wire:submit="addNote" class="mt-6 space-y-6">
            <div x-data="{ count: 0 }" @note-created.window="count = 0">
                <x-input-label for="content" :value="__('Nueva Nota')" />
                <textarea
                    wire:model="content"
                    x-init="count = $el.value.length"
                    @input="count = $el.value.length"
                    id="content"
                    rows="3"
                    maxlength="300"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                ></textarea>
                <p class="mt-1 text-xs text-gray-500 text-right" x-text="count + '/300'"></p>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>{{ __('Agregar Nota') }}</x-primary-button>

                <div
                    x-data="{ shown: false, timeout: null }"
                    x-init="@this.on('note-created', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000); })"
                    x-show.transition.out.opacity.duration.1500ms="shown"
                    x-transition:leave.opacity.duration.1500ms
                    style="display: none;"
                    class="text-sm font-medium text-green-600"
                >
                    {{ __('Nota guardada correctamente.') }}
                </div>
            </div>
        </form>
    @endcan

    <div class="mt-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Fecha') }}</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Autor') }}</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Contenido') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($this->notes as $note)
                    <tr>
                        <td class="px-3 py-2 text-sm text-gray-500 whitespace-nowrap">{{ $note->created_at->format('d-m-Y H:i') }}</td>
                        <td class="px-3 py-2 text-sm font-medium text-gray-700 whitespace-nowrap">{{ $note->author->name }}</td>
                        <td class="px-3 py-2 text-sm text-gray-900">{{ $note->content }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-3 py-4 text-sm text-gray-500">{{ __('Todavía no se han registrado notas para este jugador.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
