<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <section class="max-w-screen-xl mx-auto">
        <div class="container flex flex-col md:flex-row justify-between items-start md:items-center gap-4 px-4">
            @php
                $segments = request()->segments();
                $bagian = $segments[1] ?? null;
                $mode = $segments[2] ?? null;

                $bagianLabel = match ($bagian) {
                    'utuh' => 'Utuh',
                    'otakkiri' => 'Kiri',
                    'otakkanan' => 'Kanan',
                    'otakcerebellum' => 'Cerebellum',
                    default => null,
                };

                $modeLabel = $mode === 'AR' ? 'AR Mode' : null;
            @endphp

            <nav class="flex text-md text-white mx-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center text-sm">
                    <li>
                        <a href="/" class="text-white hover:text-pink-500">Home</a>
                    </li>

                    @if ($segments[0] === 'otak3d')
                        <li class="mx-2 text-gray-400 font-semibold px-2"> > </li>
                        <li>
                            <a href="/otak3d" class="text-white hover:text-pink-500">Otak 3D</a>
                        </li>
                    @endif

                    @if ($bagianLabel)
                        <li class="mx-2 text-gray-400 font-semibold px-2"> > </li>
                        <li>
                            <span class="text-white">{{ $bagianLabel }}</span>
                        </li>
                    @endif

                    @if ($modeLabel)
                        <li class="mx-2 text-gray-400 font-semibold px-2"> > </li>
                        <li>
                            <span class="text-white">{{ $modeLabel }}</span>
                        </li>
                    @endif
                </ol>
            </nav>

            <button onclick="printPDF()"
                class="self-end md:self-auto bg-pink-600 mx-8 cursor-pointer text-white px-4 py-2 rounded hover:bg-pink-500">
                Cetak Modul
            </button>
        </div>
    </section>
</div>
