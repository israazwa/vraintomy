<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div>
    <section class="flex items-center justify-center min-h-screen bg-gradient-to-br from-gray-800 to-gray-700 px-4">
        <!-- Card -->
        <div class="w-full max-w-md bg-white/90 backdrop-blur-sm shadow-2xl rounded-2xl p-8 border border-gray-200">
            <!-- Header -->
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-4">
                {{ __('Forgot Password') }}
            </h2>

            <!-- Description -->
            <div class="mb-6 text-sm text-gray-600 text-center leading-relaxed">
                {{ __('No problem! Enter your email address below and we’ll send you a link to reset your password.') }}
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form -->
            <form wire:submit="sendPasswordResetLink" class="space-y-6">
                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-semibold" />
                    <x-text-input 
                        wire:model="email" 
                        id="email" 
                        type="email" 
                        name="email" 
                        required 
                        autofocus
                        class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-center">
                   <x-primary-button 
                    wire:click="sendPasswordResetLink"
                    wire:loading.attr="disabled"
                    wire:target="sendPasswordResetLink"
                    class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-md transition duration-200 flex items-center justify-center"
                >
                    <!-- Normal State -->
                    <span wire:loading.remove wire:target="sendPasswordResetLink">
                        {{ __('Send Reset Link') }}
                    </span>

                    <!-- Loading State -->
                    <span wire:loading wire:target="sendPasswordResetLink" class="flex items-center">
                        {{ __('Processing...') }}
                    </span>
                </x-primary-button>
                </div>
            </form>
        </div>
    </section>
</div>
