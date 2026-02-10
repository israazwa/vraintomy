<div class="min-h-screen bg-gray-900 py-12 px-6">

    <!-- Modal Peringatan -->
    <div
        x-data="{ showModal: {{ session()->has('error') || session()->has('success') ? 'false' : 'true' }} }"
        x-show="showModal"
        x-transition.opacity.duration.300ms
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm"
    >
        <div class="bg-gray-800 text-white rounded-xl shadow-2xl max-w-lg w-full p-6 relative transform transition-all scale-100">
            <button @click="showModal = false" class="absolute top-3 right-3 text-gray-400 hover:text-gray-200 text-2xl font-bold">&times;</button>
            <h2 class="text-2xl font-bold text-red-500 mb-4">⚠️ PERINGATAN!</h2>
            <p class="text-gray-200 leading-relaxed">
                Pre-test ini hanya dapat dikerjakan satu kali. Jika Anda ingin mengulang, silakan hubungi Admin dengan menyertakan username atau email Anda.
            </p>
            <div class="mt-6 text-right">
                <button @click="showModal = false"
                        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                    SAYA PAHAM
                </button>
            </div>
        </div>
    </div>

    <!-- Flash Error -->
    @if (session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
             x-transition.opacity.duration.300ms
             class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('error') }}
        </div>
    @endif

    <!-- Konten Pretest -->
    <div class="max-w-5xl mx-auto p-8 bg-gray-800 text-white rounded-2xl shadow-xl">
        <h2 class="text-3xl font-bold mb-8 text-center flex items-center justify-center space-x-3">
            <span>Pretest Pilihan Ganda</span>
        </h2>

        <form wire:submit.prevent="submit" class="space-y-10">
            @foreach ($soal as $index => $question)
                <div class="border-b border-gray-700 pb-6">
                    <p class="font-semibold mb-4 text-lg">
                        {{ $index + 1 }}. {{ $question->question_text }}
                    </p>

                    @if ($question->image_path)
                        <div class="mb-4 flex justify-center">
                            <img src="{{ asset('storage/' . $question->image_path) }}"
                                 alt="Gambar Soal"
                                 class="rounded-lg shadow-md max-w-full h-auto md:max-w-[600px] lg:max-w-[300px] xl:max-w-[280px]">
                        </div>
                    @endif

                    <div class="space-y-3">
                        @foreach ($question->choices as $choice)
                            <label class="block">
                                <input type="radio"
                                    wire:model="answers.{{ $question->id }}"
                                    name="answers[{{ $question->id }}]"   {{-- tambahkan ini --}}
                                    value="{{ $choice->id }}"
                                    class="peer hidden">
                                <div class="flex items-center px-4 py-3 border border-gray-600 rounded-lg cursor-pointer transition-all
                                            peer-checked:border-yellow-500 peer-checked:bg-yellow-600
                                            hover:border-yellow-400 hover:bg-gray-700">
                                    <span class="text-gray-100">{{ $choice->choice_text }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="text-right">
                <button type="submit"
                        class="bg-orange-500 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-yellow-600 transition transform hover:scale-95">
                     Submit Jawaban
                </button>
            </div>
        </form>
    </div>
</div>