<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div class="mb-4 space-y-3">
        <div class="rounded-md bg-gray-100 p-4 text-sm text-gray-700">
            <p class="font-semibold">{{ __('Credenciales de prueba (Agentes de Soporte - Pueden agregar notas)') }}</p>
            <p>{{ __('Correo') }}: <span class="font-mono">agent1@player-notes.test</span>, <span class="font-mono">agent2@player-notes.test</span>, <span class="font-mono">agent3@player-notes.test</span></p>
            <p>{{ __('Contraseña') }}: <span class="font-mono">password</span></p>
        </div>

        <div class="rounded-md bg-gray-100 p-4 text-sm text-gray-700">
            <p class="font-semibold">{{ __('Credenciales de prueba (Agente de Soporte - Solo Lectura)') }}</p>
            <p>{{ __('Puede ver, pero no puede agregar notas') }}</p>
            <p>{{ __('Correo') }}: <span class="font-mono">agent.readonly@player-notes.test</span></p>
            <p>{{ __('Contraseña') }}: <span class="font-mono">password</span></p>
        </div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</div>
