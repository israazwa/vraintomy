<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
   <div wire:poll.500ms>
        <div class="p-4 bg-gray-800 text-gray-100">
            <div class="mb-4">
                <input type="text"
                    wire:model.debounce.300ms="search"
                    placeholder="Cari nama atau email..."
                    class="w-full px-3 py-2 rounded bg-gray-700 text-gray-100 focus:outline-none focus:ring focus:ring-blue-500">
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-600 bg-gray-800 rounded-lg shadow">
                    <thead class="bg-gray-900 text-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Nama</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Email</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold">Nilai Pretest</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold">Nilai Posttest</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-600">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-600 transition">
                                <td class="px-4 py-2">{{ $user->name }}</td>
                                <td class="px-4 py-2">{{ $user->email }}</td>
                                <td class="px-4 py-2 text-center">{{ $user->nilai->pretest ?? '-' }}</td>
                                <td class="px-4 py-2 text-center">{{ $user->nilai->posttest ?? '-' }}</td>
                                <td class="px-4 py-2 text-center space-x-2">
                                    <a href="{{ route('admin.detail.livewire', ['id' => $user->id, 'tipe' => 'pretest']) }}"
                                    class="inline-block px-3 py-1 bg-blue-600 hover:bg-blue-500 text-white text-xs rounded">
                                        Detail Pretest
                                    </a>
                                    <a href="{{ route('admin.detail.livewire', ['id' => $user->id, 'tipe' => 'posttest']) }}"
                                    class="inline-block px-3 py-1 bg-green-600 hover:bg-green-500 text-white text-xs rounded">
                                        Detail Posttest
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-2 text-center text-gray-400">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
