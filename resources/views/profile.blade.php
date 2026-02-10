<x-app-layout>
    @if (Route::has('login'))
              <livewire:layout.navigation />
    @endif
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 mt-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="bg-white text-gray-900 rounded-2xl shadow-xl w-full p-10">
                <h2 class="text-3xl font-bold text-center mb-10">Hasil Tes Anda</h2>

                <div class="grid grid-cols-3 items-center">
                    @php
                        $nilai = \App\Models\Nilai::where('user_id', \Illuminate\Support\Facades\Auth::id())->first();
                    @endphp


                    <!-- Pretest -->
                    <div class="text-center">
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Pretest</h3>
                        <p class="text-5xl font-bold text-yellow-500">
                            {{ $nilai->pretest ?? '-' }}
                        </p>
                        <p class="text-sm text-gray-500 mt-2">Nilai sebelum belajar</p>
                    </div>

                    <!-- Nilai Utama -->
                    <div class="text-center bg-gray-100 rounded-xl p-6 shadow-lg">
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Nilai Anda</h3>
                        <p class="text-6xl font-extrabold text-green-600">
                            {{ $nilai->pretest ?? 0 }} / {{ $nilai->posttest ?? 0 }}
                        </p>
                        <p class="text-sm text-gray-500 mt-2">Perbandingan Pretest & Posttest</p>
                    </div>

                    <!-- Posttest -->
                    <div class="text-center">
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Posttest</h3>
                        <p class="text-5xl font-bold text-blue-500">
                            {{ $nilai->posttest ?? '-' }}
                        </p>
                        <p class="text-sm text-gray-500 mt-2">Nilai setelah belajar</p>
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
    <livewire:layout.footer />
</x-app-layout>
