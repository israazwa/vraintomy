<div>
    <div class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-6">
        @php
        $warnaNilai = match(true) {
            $nilai < 50 => 'text-red-500',
            $nilai < 60 => 'text-yellow-400',
            default => 'text-green-400',
        };

        $pesan = match(true) {
            $nilai < 50 => 'Nice try, belajar lebih giat lagi ya!.',
            $nilai < 60 => 'Sedikit lagi! Tingkatkan semangat belajarmu.',
            default => 'Selamat! Kamu dinyatakan lulus posttest.',
        };
    @endphp

    <section class=" flex justify-center">
        <div class="bg-gray-700 text-gray-100 rounded-xl p-6 w-full max-w-md">
            <h2 class="text-center text-white text-xl font-semibold mb-4">Halo, {{ $user['name'] }}</h2>

            <div class="text-center">
                <p class="text-gray-300 mb-1 text-lg"><?= $title; ?> Kamu :</p>
                <h1 class="text-5xl font-bold {{ $warnaNilai }}">{{ $nilai }}</h1>
                <p class="mt-3 text-base text-gray-200 italic">{{ $pesan }}</p>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-block bg-pink-600 hover:bg-pink-700 text-white font-medium py-2 px-4 rounded transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
    </div>
</div>
