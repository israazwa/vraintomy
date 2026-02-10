<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <div class="p-6 bg-gray-900 text-white rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6">Page Management</h2>

        {{-- Status Halaman --}}
        <div class="grid grid-cols-2 md:grid-cols-2 gap-4 mb-8">
            <button wire:click="toggle('pretest_active')"
                    class="px-4 py-2 rounded-lg font-semibold
                        {{ $status->pretest_active ? 'bg-green-600' : 'bg-red-600' }}">
                Pretest {{ $status->pretest_active ? 'Aktif' : 'Nonaktif' }}
            </button>

            <button wire:click="toggle('postest_active')"
                    class="px-4 py-2 rounded-lg font-semibold
                        {{ $status->postest_active ? 'bg-green-600' : 'bg-red-600' }}">
                Posttest {{ $status->postest_active ? 'Aktif' : 'Nonaktif' }}
            </button>
        </div>

        {{-- Daftar User + Nilai --}}
        <div class="overflow-x-auto bg-gray-800 rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-center">Pretest</th>
                        <th class="px-4 py-2 text-center">Posttest</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach ($users as $u)
                        <tr>
                            <td class="px-4 py-2">{{ $u->name }}</td>
                            <td class="px-4 py-2">{{ $u->email }}</td>
                            <td class="px-4 py-2 text-center">{{ $u->nilai?->pretest ?? '-' }}</td>
                            <td class="px-4 py-2 text-center">{{ $u->nilai?->posttest ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>

    <script>
        window.addEventListener('notify', event => {
            alert(event.detail.message);
        });
    </script>
</div>
