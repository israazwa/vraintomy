<div >
    {{-- Do your work, then step back. --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    <section x-data="{ showResetModal: false }" class="min-h-screen bg-gray-800 text-white">
    <div class="yapping mx-3 pt-6">
        <p class="text-2xl font-bold">Manajemen Akun</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <div class="mx-4 mt-4 mb-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <!-- Tombol Reset Semua Jawaban -->
        <button type="button"
                @click="showResetModal = true"
                class="hover:cursor-pointer inline-flex items-center gap-1 px-3 py-2 bg-purple-600 hover:bg-red-500 text-white text-xs font-medium rounded-md transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v6h6M20 20v-6h-6M4 10a9 9 0 0114.5-6.36M20 14a9 9 0 01-14.5 6.36" />
            </svg>
            Reset Jawaban Semua Akun
        </button>
        </div>
    </div>

    <div  class="overflow-x-auto mx-4 bg-gray-800 rounded-lg shadow">
        
        <div>
            <table class="min-w-full divide-y divide-gray-700 text-sm text-left text-gray-300">
            <thead class="bg-gray-700 text-xs uppercase text-gray-400">
                <tr>
                <th class="px-6 py-4">#</th>
                <th class="px-6 py-4">Nama</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4 text-center">Peran</th>
                <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @forelse ($users as $index => $user)
                <tr x-data="{ showKick: false, showRole: false, showReset: false }" class="hover:bg-gray-700 transition">
                    <td class="px-6 py-4 font-semibold text-gray-200">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-gray-400">{{ $user->email }}</td>
                    <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold
                        {{ $user->role === 'admin' ? 'bg-blue-600 text-white' : 'bg-green-600 text-white' }}">
                        {{ ucfirst($user->role ?? 'peserta') }}
                    </span>
                    </td>
                    <td class="px-6 py-4 text-center space-x-2" x-data="{ showModal: false, actionUrl: '', method: 'POST' }">
                    <div x-data="{ showConfirm: false }" class="inline-block">
                        <button type="button"
                            @click="showConfirm = true"
                            class="hover:cursor-pointer inline-flex items-center gap-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-500 text-white text-xs font-medium rounded-md transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                            </svg>
                            {{ $user->role === 'admin' ? 'Jadikan Peserta' : 'Jadikan Admin' }}
                        </button>

                        <!-- Modal Konfirmasi -->
                        <div x-show="showConfirm" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
                            <div class="bg-gray-900 rounded-xl shadow-2xl max-w-sm w-full p-6 relative">
                                <h2 class="text-lg font-bold text-white mb-3">Konfirmasi Ubah Peran</h2>
                                <p class="text-sm text-gray-200 mb-6">
                                    Apakah Anda yakin ingin mengubah peran pengguna ini menjadi
                                    <strong>{{ $user->role === 'admin' ? 'Peserta' : 'Admin' }}</strong>?
                                </p>

                                <div class="flex justify-end gap-3">
                                    <button @click="showConfirm = false"
                                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-gray-800 rounded-lg text-sm hover:cursor-pointer">
                                        Batal
                                    </button>

                                    <form action="{{ route('admin.akun.ubahPeran', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-4 py-2 bg-yellow-500 hover:bg-red-500 text-gray-800 rounded-lg text-sm hover:cursor-pointer">
                                            Ya, Ubah
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button"
                        @click="showModal = true; actionUrl = '{{ route('admin.resetPosttest', $user->id) }}'; method = 'DELETE'"
                        class="hover:cursor-pointer inline-flex items-center gap-1 px-3 py-1.5 bg-red-700 hover:bg-red-600 text-white text-xs font-medium rounded-md transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v6h6M20 20v-6h-6M4 10a9 9 0 0114.5-6.36M20 14a9 9 0 01-14.5 6.36" />
                        </svg>
                        Reset Posttest
                    </button>


                    <button type="button"
                        @click="showModal = true; actionUrl = '{{ route('admin.akun.hapus', $user->id) }}'; method = 'DELETE'"
                        class="hover:cursor-pointer inline-flex items-center gap-1 px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs font-medium rounded-md transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Tendang
                    </button>

                    <button type="button"
                        @click="showModal = true; actionUrl = '{{ route('admin.akun.resetJawaban', $user->id) }}'; method = 'PATCH'"
                        class="hover:cursor-pointer inline-flex items-center gap-1 px-3 py-1.5 bg-purple-600 hover:bg-purple-500 text-white text-xs font-medium rounded-md transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v6h6M20 20v-6h-6M4 10a9 9 0 0114.5-6.36M20 14a9 9 0 01-14.5 6.36" />
                        </svg>
                        Reset Jawaban
                    </button>


                    <div x-show="showModal" class="fixed inset-0 bg-black/70  z-50 flex items-center justify-center"
                        x-transition.opacity>
                        <div class="bg-gray-800 text-white rounded-lg shadow-xl max-w-md w-full p-6">
                            <h2 class="text-lg font-semibold mb-4">Konfirmasi Aksi</h2>
                            <p class="mb-6 text-sm text-gray-300">Apakah kamu yakin ingin melanjutkan aksi ini?</p>
                            <div class="flex justify-end space-x-3">
                                <button @click="showModal = false"
                                        class="px-4 py-2 bg-gray-600 hover:bg-gray-500 rounded text-sm font-medium hover:cursor-pointer">
                                    Batal
                                </button>
                                <form :action="actionUrl" method="POST">
                                    <template x-if="method === 'DELETE'">
                                        <input type="hidden" name="_method" value="DELETE">
                                    </template>
                                    <template x-if="method === 'PATCH'">
                                        <input type="hidden" name="_method" value="PATCH">
                                    </template>
                                    @csrf
                                    <button type="submit"
                                            class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded text-sm font-semibold hover:cursor-pointer">
                                        Ya, Lanjutkan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-6 text-center text-gray-400">Tidak ada akun pengguna.</td>
                </tr>
                @endforelse
            </tbody>
            </table>
        </div>
        <div class="mx-4 my-6">
            {{ $users->withQueryString()->links('pagination::tailwind') }}
            </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div x-show="showResetModal"
        class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center"
        x-transition>
        <div class="bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md text-white z-50">
        <h2 class="text-lg font-bold mb-4">Konfirmasi Reset Jawaban</h2>
        <p class="text-sm text-gray-300 mb-6">Tindakan ini akan menghapus semua jawaban dari semua akun. Lanjutkan?</p>

        <div class="flex justify-end gap-3">
            <button @click="showResetModal = false"
                    class="px-4 py-2 bg-gray-600 hover:bg-gray-500 rounded text-sm font-medium transition hover:cursor-pointer">
            Batal
            </button>

            <form action="{{ route('admin.akun.resetSemuaJawaban') }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded text-sm font-medium transition hover:cursor-pointer">
                Ya, Reset
            </button>
            </form>
        </div>
        </div>
    </div>
    </section>
    <div x-data="{ showModal: false, actionUrl: '', method: 'POST' }">
        <!-- Modal Overlay -->
        <div x-show="showModal" class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center"
            x-transition.opacity>
            <!-- Modal Box -->
            <div class="bg-gray-800/80 text-white rounded-lg shadow-xl max-w-md w-full p-6">
                <h2 class="text-lg font-semibold mb-4">Konfirmasi Aksi</h2>
                <p class="mb-6 text-sm text-gray-300">Apakah kamu yakin ingin melanjutkan aksi ini?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showModal = false"
                            class="px-4 py-2 bg-gray-600 hover:bg-gray-500 rounded text-sm font-medium">
                        Batal
                    </button>
                    <form :action="actionUrl" method="POST" x-ref="form">
                        <template x-if="method === 'DELETE'">
                            <input type="hidden" name="_method" value="DELETE">
                        </template>
                        <template x-if="method === 'PATCH'">
                            <input type="hidden" name="_method" value="PATCH">
                        </template>
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded text-sm font-semibold">
                            Ya, Lanjutkan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
