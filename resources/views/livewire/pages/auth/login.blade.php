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

        $this->redirectIntended(
            default: route('dashboard', absolute: false),
            navigate: true
        );
    }
};
?>

<div class="min-h-screen flex items-center justify-center bg-gray-700 px-6">
    <!-- Card -->
    <div class="bg-gray-900 shadow-lg rounded-lg p-8 flex flex-col md:flex-row items-center md:items-start md:justify-center">
        
        <!-- Logo -->
        <div class="mb-6 md:mb-0 md:mr-12 flex justify-center md:justify-start">
            <img src="{{ asset('logo.png') }}" 
                 alt="Logo" 
                 class="h-32 md:h-60 w-auto object-contain" />
        </div>

        <!-- Form -->
        <div class="w-full max-w-md">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form wire:submit="login">
                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input wire:model="form.email"
                                  id="email"
                                  class="block mt-1 w-full text-orange-800"
                                  type="email"
                                  name="email"
                                  required
                                  autofocus
                                  autocomplete="username" />
                    <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input wire:model="form.password"
                                  id="password"
                                  class="block mt-1 w-full text-orange-800"
                                  type="password"
                                  name="password"
                                  required
                                  autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember" class="inline-flex items-center">
                        <input wire:model="form.remember"
                               id="remember"
                               type="checkbox"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                               name="remember">
                        <span class="ms-2 text-sm text-gray-400">{{ __('Remember me') }}</span>
                    </label>
                </div>  

                <div class="mt-6 flex flex-col gap-4">
                    <!-- Login Row -->
                    <div class="flex flex-col md:flex-row gap-3">
                        <!-- Login Button -->
                        <button 
                            class="flex-1 inline-flex items-center justify-center px-5 py-2.5 
                                bg-indigo-600 text-white font-semibold rounded-lg shadow-md 
                                hover:bg-indigo-700 transition-colors duration-300">
                            {{ __('Log in') }}
                        </button>

                        <!-- Google Login -->
                        <a href="{{ route('google.login') }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5
                                bg-red-600 text-white font-semibold rounded-lg shadow-md
                                hover:bg-red-700 transition-colors duration-300">
                            <svg class="w-7 h-7 mr-3" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21.35 11.1h-9.17v2.92h5.44c-.24 1.4-1.64 4.1-5.44 4.1-3.28 0-5.96-2.7-5.96-6s2.68-6 5.96-6c1.87 0 3.12.8 3.84 1.49l2.62-2.54C17.07 3.9 14.9 3 12.18 3 6.99 3 2.9 7.1 2.9 12.3s4.09 9.3 9.28 9.3c5.36 0 8.9-3.77 8.9-9.07 0-.61-.07-1.07-.17-1.43z"/>
                            </svg>
                            <span>{{ __('Login dengan Google') }}</span>
                        </a>
                    </div>

                    <!-- Forgot Password & Register -->
                    <div class="flex flex-col md:flex-row md:justify-between items-center text-sm mt-2">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" 
                            class="font-medium text-pink-600 hover:text-pink-700 transition-colors duration-300"
                            wire:navigate>
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif

                        <p class="text-gray-400 mt-2 md:mt-0">
                            {{ __("Don't have an account?") }}
                            <a href="{{ route('register') }}" 
                            class="font-medium text-blue-600 hover:text-blue-700 transition-colors duration-300"
                            wire:navigate>
                                {{ __('Register') }}
                            </a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>