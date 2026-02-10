<section>
<div>
    {{-- Success is as dangerous as failure. --}}
    <header class="w-full bg-gray-700 py-6 px-4 md:px-8 mt-25">
        <div class="max-w-screen-xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <!-- Judul -->
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight leading-tight text-white">
            Visualisasi Otak Interaktif
            </h1>

            <!-- Tombol -->
            <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto mr-5">
                <div class="flex flex-col md:flex-row gap-4">
                @php
                $currentPath = request()->path(); 
                $isAR = Str::contains($currentPath, 'AR');
                $basePath = $isAR ? Str::replaceLast('/AR', '', $currentPath) : $currentPath;
                @endphp
                <a href="/{{ $basePath }}"
                    class="inline-flex items-center justify-center px-6 py-2 text-sm font-semibold text-white rounded-lg shadow-md transition duration-300 focus:outline-none focus:ring-2 focus:ring-pink-300
                    {{ !$isAR ? 'bg-green-600 hover:bg-pink-600' : 'bg-gray-700 border border-white hover:bg-pink-600' }}" wire:prefetch>
                    VR Mode
                </a>
                {{-- AR Mode --}}
                <a href="/{{ $basePath }}/AR"
                    class="inline-flex items-center justify-center px-6 py-2 text-sm font-semibold text-white rounded-lg shadow-md transition duration-300 focus:outline-none focus:ring-2 focus:ring-pink-300
                    {{ $isAR ? 'bg-green-600 hover:bg-pink-600' : 'bg-gray-700 border border-white hover:bg-pink-600' }}" wire:prefetch>
                    AR Mode
                </a>
                </div>
            </div>
        </div>
    </header>
     @php
        $current = Route::currentRouteName();
        $isAR = Str::endsWith($current, 'AR');
        $suffix = $isAR ? '/AR' : '';
        @endphp

        <div class="w-full max-w-screen-xl mx-auto">
        {{-- Mobile: Dropdown --}}
        <div class="block md:hidden px-3 py-1">
            <select onchange="location = this.value;"
                    class="w-full border-white/50 border bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg shadow">
                <option value="{{ url('otak3d/utuh' . $suffix) }}"
                    {{ request()->is('otak3d/utuh*') ? 'selected' : '' }}
                    class="bg-gray-700 text-white" wire:prefetch>
                    Otak Utuh
                </option>
                <option value="{{ url('otak3d/otakkanan' . $suffix) }}"
                    {{ request()->is('otak3d/otakkanan*') ? 'selected' : '' }}
                    class="bg-gray-700 text-white" wire:prefetch>
                    Otak Kanan
                </option>
                <option value="{{ url('otak3d/otakkiri' . $suffix) }}"
                    {{ request()->is('otak3d/otakkiri*') ? 'selected' : '' }}
                    class="bg-gray-700 text-white" wire:prefetch>
                    Otak Kiri
                </option>
                <option value="{{ url('otak3d/otakcerebellum' . $suffix) }}"
                    {{ request()->is('otak3d/otakcerebellum*') ? 'selected' : '' }}
                    class="bg-gray-700 text-white" wire:prefetch>
                    Cerebellum
                </option>
            </select>
        </div>

        {{-- Desktop: Grid/Flex --}}
        <div class="hidden md:flex md:flex-wrap gap-2 px-3 py-1">
            <a href="{{ url('otak3d/utuh' . $suffix) }}"
            wire:prefetch
            class="border-white/50 border {{ request()->is('otak3d/utuh*') ? 'bg-green-600 hover:bg-green-700' : 'bg-transparent hover:bg-orange-700' }} text-white font-semibold py-2 px-4 rounded-lg shadow text-center">
            Otak Utuh
            </a>

            <a href="{{ url('otak3d/otakkanan' . $suffix) }}"
            wire:prefetch
            class="border-white/50 border {{ request()->is('otak3d/otakkanan*') ? 'bg-green-600 hover:bg-green-700' : 'bg-transparent hover:bg-orange-700' }} text-white font-semibold py-2 px-4 rounded-lg shadow text-center">
            Otak Kanan
            </a>

            <a href="{{ url('otak3d/otakkiri' . $suffix) }}"
            wire:prefetch
            class="border-white/50 border {{ request()->is('otak3d/otakkiri*') ? 'bg-green-600 hover:bg-green-700' : 'bg-transparent hover:bg-orange-700' }} text-white font-semibold py-2 px-4 rounded-lg shadow text-center">
            Otak Kiri
            </a>

            <a href="{{ url('otak3d/otakcerebellum' . $suffix) }}"
            wire:prefetch
            class="border-white/50 border {{ request()->is('otak3d/otakcerebellum*') ? 'bg-green-600 hover:bg-green-700' : 'bg-transparent hover:bg-orange-700' }} text-white font-semibold py-2 px-4 rounded-lg shadow text-center">
            Cerebellum
            </a>
        </div>
    </div>
</section>