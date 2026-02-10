<x-app-layout>
    <livewire:components.admin.aside />
    <div class="p-4 lg:p-6 bg-gray-800 lg:ml-64">
        <div class="p-6 bg-gray-700 min-h-screen text-gray-100">
            <h2 class="text-2xl font-bold mb-6">
                Detail Nilai {{ ucfirst($tipe) }} - {{ $user->name }}
            </h2>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-600 bg-gray-800 rounded-lg shadow">
                    <thead class="bg-gray-900 text-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-semibold">No</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Pertanyaan</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Jawaban</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-600">
                        @foreach($jawabanTipe as $index => $jawaban)
                            <tr class="hover:bg-gray-600 transition">
                                <td class="px-4 py-2">{{ $index + 1 }}</td>
                                <td class="px-4 py-2">{{ $jawaban->question->question_text ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $jawaban->choice->choice_text ?? '-' }}</td>
                                <td class="px-4 py-2 text-center">
                                @if($jawaban->choice && $jawaban->choice->is_correct)
                                    <span class="inline-block px-2 py-1 text-xs font-semibold bg-green-600 text-white rounded">
                                        Benar
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-1 text-xs font-semibold bg-red-600 text-white rounded">
                                        Salah
                                    </span>
                                @endif
                            </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>