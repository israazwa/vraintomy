<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
   <section class="min-h-screen flex items-center justify-center bg-gray-900 px-6">
        <div class="w-full max-w-md bg-gray-800 rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-center text-white mb-6">
                {{ __('Create an Account') }}
            </h2>

            <form wire:submit="register" class="space-y-5">
                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-gray-300" />
                    <x-text-input wire:model="name" id="name" 
                        class="mt-1 w-full rounded-lg border-gray-700 bg-gray-700 text-white focus:border-pink-700 focus:ring-pink-700" 
                        type="text" name="name" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-orange-500" />
                </div>

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
                    <x-text-input wire:model="email" id="email" 
                        class="mt-1 w-full rounded-lg border-gray-700 bg-gray-700 text-white focus:border-pink-700 focus:ring-pink-700" 
                        type="email" name="email" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-orange-500" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-gray-300" />
                    <x-text-input wire:model="password" id="password" 
                        class="mt-1 w-full rounded-lg border-gray-700 bg-gray-700 text-white focus:border-pink-700 focus:ring-pink-700" 
                        type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-orange-500" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-300" />
                    <x-text-input wire:model="password_confirmation" id="password_confirmation" 
                        class="mt-1 w-full rounded-lg border-gray-700 bg-gray-700 text-white focus:border-pink-700 focus:ring-pink-700" 
                        type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-orange-500" />
                </div>

                <!-- Actions -->
                <div class="flex flex-col items-center gap-4 mt-6">
                    <a href="{{ route('login') }}" wire:navigate
                    class="text-sm text-gray-300 hover:text-green-600 transition-colors">
                        {{ __('Already registered? Log in') }}
                    </a>

                    <x-primary-button class="w-full bg-pink-700 hover:bg-orange-500 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </section>
</div>
