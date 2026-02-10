<div>
    {{-- The Master doesn't talk, he acts. --}}
    <footer class="bg-gray-700 text-white pt-16 pb-10">
        <div class="max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <!-- Logo & Deskripsi -->
            <div>
                <div class="flex gap-2 items-center justify-start overflow-x-auto px-2 logoa">
                @foreach ([
                    '/kemendikti.png',
                    '/berdampak.png',
                    '/belmawa.png',
                    '/univadibuana.png',
                    '/logolidm.png',
                    '/udinus.png',
                    '/logo.png',
                ] as $logo)
                    <div class="md:w-15 md:h-15 w-10 h-10 mb-5 flex items-center justify-center flex-shrink-0">
                    <img src="{{ $logo }}" alt="Logo" class="h-full w-auto object-contain noselect transition">
                    </div>
                @endforeach
                </div>
                <p class="text-sm text-white/60 max-w-md text-justify">
                VRaintomy adalah media pembelajaran anatomi otak berbasis Virtual Reality. Aplikasi ini memungkinkan pengguna untuk mengenal struktur otak secara interaktif dalam tampilan tiga dimensi.
                </p>
            </div>

            <!-- Navigasi 2 Kolom Centered -->
            <div class="text-center">
                <h4 class="text-lg font-semibold mb-6">Navigasi</h4>
                <div class="grid grid-cols-2 gap-4 justify-center">
                <ul class="space-y-4">
                    <li><a href="/home" class="text-white/70 hover:text-pink-400 transition">Home</a></li>
                    <li><a href="/pretest" class="text-white/70 hover:text-pink-400 transition">Pretest</a></li>
                </ul>
                <ul class="space-y-4">
                    <li><a href="/otak3d" class="text-white/70 hover:text-pink-400 transition">3D Model</a></li>
                    <li><a href="/posttest" class="text-white/70 hover:text-pink-400 transition">Posttest</a></li>
                </ul>
                </div>
            </div>

            </div>

            <!-- Copyright -->
            <div class="mt-10 border-t border-white/20 pt-6 text-center text-sm text-white/60">
            © {{ date('Y') }} – Virtual Reality Brain Anatomy
            </div>
        </div>
    </footer>
</div>
