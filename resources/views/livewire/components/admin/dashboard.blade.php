<section>
    <div>
        {{-- The best athlete wants his opponent at his best. --}}
        <div  class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div wire:poll.100ms class="bg-gray-800 p-4 rounded shadow border border-gray-700">
            <h3 class="font-semibold text-white">Akun Terdaftar</h3>
            <p class="text-sm text-gray-400">Jumlah pengguna: <?= $totalp; ?></p>
            </div>
            <div class="bg-gray-800 p-4 rounded shadow border border-gray-700">
                <h3 class="font-semibold text-white">Aktivitas</h3>
                <p class="text-sm text-gray-400">Login terakhir: <?= $aktif; ?></p>
            </div>
            @if ($allActive)
            <div class="bg-green-700 p-4 rounded shadow border border-gray-700 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-white flex items-center gap-2">
                        MAIN APP
                    </h3>
                    <p class="text-sm text-white/80">Semua fitur aktif</p>
                    <p class="text-xs text-white">refresh halaman untuk memastikan</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            @else
                <div class="bg-red-700 p-4 rounded shadow border border-gray-700 flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-white flex items-center gap-2">
                            MAIN APP
                        </h3>
                        <p class="text-sm text-white">Terdapat Fitur Tidak Aktif</p>
                        <p class="text-xs text-white">refresh halaman untuk memastikan</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.29 3.86a1.5 1.5 0 012.42 0l8.12 13.86A1.5 1.5 0 0119.12 20H4.88a1.5 1.5 0 01-1.71-2.28L10.29 3.86zM12 9a.75.75 0 01.75.75v3a.75.75 0 01-1.5 0v-3A.75.75 0 0112 9zm0 7a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                </div>
            @endif
                </div> 
            </div>
            <livewire:pages.admin.control-page/>
            <livewire:components.admin.chart />
        </div>

    </div>
</section>
