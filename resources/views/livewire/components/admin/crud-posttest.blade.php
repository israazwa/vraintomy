<div>
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
    <div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @if ($errors->any())
            <div class="mb-4 p-4 rounded bg-red-100 text-red-700 border border-red-300">
                <strong class="block font-semibold mb-2">Terjadi kesalahan:</strong>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="buffer h-full min-h-200">
        <div class="container mx-auto px-4 py-2">
        <div class="container flex items-center justify-between p-3">
        <h1 class="text-3xl font-bold mb-2 text-white">Manajemen Soal</h1>

        <!-- Tombol -->
        <div x-data="{ open: false }">
        <!-- Tombol -->
        <button @click="open = true" class="bg-pink-700 text-white px-4 py-2 rounded hover:bg-green-600 my-3 hover:cursor-pointer">
            + Tambah Soal
        </button>

        <!-- Modal -->
        <div x-show="open" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-xl text-white">
            <h2 class="text-2xl font-bold mb-6 border-b border-gray-700 pb-2">Tambah Soal</h2>

            <form action="{{ route($routePrefix . '.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Teks Soal -->
                <div>
                    <label class="block font-semibold mb-1">Teks Soal</label>
                    <textarea name="question_text" rows="3"
                        class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none"
                        required>{{ old('question_text') }}</textarea>
                </div>

                <!-- Gambar Soal -->
                <div>
                <label class="block font-semibold mb-2">Gambar Soal (opsional)</label>

                <!-- Drag & Drop Zone -->
                <div id="dropZone"
                    class="flex flex-col items-center justify-center w-full p-6 border-2 border-dashed border-gray-500 rounded-lg cursor-pointer bg-gray-700 text-gray-200 hover:border-yellow-400 hover:bg-gray-600 transition">
                    <svg class="w-12 h-12 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16V4m0 0l-4 4m4-4l4 4M17 8v12m0 0l-4-4m4 4l4-4"/>
                    </svg>
                    <p class="text-sm">Drag & drop gambar di sini atau klik untuk pilih file</p>
                    <input type="file" name="image" id="image" class="hidden" accept="image/*">
                </div>

                <!-- Preview -->
                <img id="previewImage" src="" class="w-32 h-auto rounded-lg mt-3 hidden border border-gray-600">
            </div>

            <script>
                const dropZone = document.getElementById('dropZone');
                const fileInput = document.getElementById('image');
                const previewImage = document.getElementById('previewImage');

                // Klik area → buka file picker
                dropZone.addEventListener('click', () => fileInput.click());

                // Drag over styling
                dropZone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropZone.classList.add('border-yellow-400', 'bg-gray-600');
                });

                dropZone.addEventListener('dragleave', () => {
                    dropZone.classList.remove('border-yellow-400', 'bg-gray-600');
                });

                // Drop file
                dropZone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropZone.classList.remove('border-yellow-400', 'bg-gray-600');
                    fileInput.files = e.dataTransfer.files;
                    previewFile(fileInput.files[0]);
                });

                // Preview saat pilih file
                fileInput.addEventListener('change', () => {
                    if (fileInput.files.length > 0) {
                        previewFile(fileInput.files[0]);
                    }
                });

                function previewFile(file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewImage.src = e.target.result;
                        previewImage.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            </script>

                <!-- Pilihan Jawaban -->
                <div>
                    <label class="block font-semibold mb-2">Pilihan Jawaban</label>
                    @for($i = 0; $i < 4; $i++)
                        <div class="flex items-center gap-4 mb-3">
                            <input type="text" name="choices[{{ $i }}][text]"
                                placeholder="Opsi {{ chr(65 + $i) }}"
                                class="flex-1 bg-gray-700 text-white border border-gray-600 rounded-lg px-3 py-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none"
                                required>
                            <label class="flex items-center gap-2 text-gray-300">
                                <input type="radio" name="correct_choice" value="{{ $i }}" required
                                    class="text-yellow-400 focus:ring-yellow-500">
                                <span class="text-sm">Benar</span>
                            </label>
                        </div>
                    @endfor
                </div>

                <!-- Tombol -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-700">
                    <button type="submit"
                        class="px-4 py-2 bg-yellow-500 text-gray-900 font-semibold rounded-lg hover:bg-yellow-600 transition">
                        Simpan
                    </button>
                    <button type="button" @click="open = false"
                        class="px-4 py-2 bg-gray-600 text-gray-200 rounded-lg hover:bg-gray-500 transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
        </div>
        </div>

        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white dark:bg-gray-800 rounded shadow">
            <thead class="bg-primary text-white">
                <tr>
                <th class="px-4 py-2 text-left">#</th>
                <th class="px-4 py-2 text-left">Soal</th>
                <th class="px-4 py-2 text-left">Gambar</th>
                <th class="px-4 py-2 text-center">Pilihan</th>
                <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $nomor=1; ?>
                <?php  foreach($questions as $question):?> 
                <tr class="border-b dark:border-gray-700 text-white">
                <td class="px-4 py-2"><?= $nomor; ?></td>
                <td class="px-4 py-2">{{ Str::limit($question->question_text, 50) }}</td>
                <td class="px-4 py-2">
                    <?php  if($question->image_path):?> 
                    <img src="{{ asset('storage/' . $question->image_path) }}" class="w-auto h-16 object-cover rounded" alt="Gambar Soal">
                    <?php else: ?>
                    <span class="text-gray-500 italic">Tidak ada</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-2">
                    <ul class="list-disc ml-4">
                    <?php $nomor++ ?>
                    <?php  foreach($question->choices as $choice):?> 
                        <li class="{{ $choice->is_correct ? 'text-green-600 font-semibold' : '' }}">
                        {{ $choice->choice_text }}
                        </li>
                    <?php  endforeach;?> 
                    </ul>
                </td>
                <td class="px-4 py-2 text-center">
                <div class="flex flex-col items-center gap-2" x-data="{ showConfirm: false }">
                    <!-- Tombol Edit -->
                    <button onclick="openEditModal({{ $question->id }})"
                        class="flex items-center gap-2 text-yellow-600 px-3 py-1 hover:cursor-pointer hover:bg-amber-800 hover:text-white rounded transition duration-200 px-3 py-1">
                        Edit
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" stroke="currentColor">
                            <path fill="none" d="M7 15h10v-1H7v1Zm0-3h3.385v-.885H8.517q.673-.82 1.548-1.372q.875-.55 1.935-.55q1.348 0 2.414.773q1.067.774 1.532 2.034h.935q-.485-1.635-1.831-2.663q-1.346-1.03-3.05-1.03q-1.225 0-2.282.606q-1.056.606-1.833 1.575V8.615H7V12Zm5.003 9q-1.866 0-3.51-.708q-1.643-.709-2.859-1.924q-1.216-1.214-1.925-2.856Q3 13.87 3 12.003q0-1.866.708-3.51q.709-1.643 1.924-2.859q1.214-1.216 2.856-1.925Q10.13 3 11.997 3q1.866 0 3.51.708q1.643.709 2.859 1.924q1.216 1.214 1.925 2.856Q21 10.13 21 11.997q0 1.866-.708 3.51q-.709 1.643-1.924 2.859q-1.214 1.216-2.856 1.925Q13.87 21 12.003 21ZM12 20q3.35 0 5.675-2.325T20 12q0-3.35-2.325-5.675T12 4Q8.65 4 6.325 6.325T4 12q0 3.35 2.325 5.675T12 20Zm0-8Z"/>
                        </svg>
                    </button>

                    <button @click="showConfirm = true"
                        class="flex items-center gap-2 text-red-600 hover:text-white hover:bg-red-600 px-3 py-1 rounded transition duration-200 hover:cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Hapus</span>
                    </button>

                    <div x-show="showConfirm" x-cloak class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
                        x-transition.opacity>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow w-full max-w-sm">
                        <h2 class="text-lg font-bold mb-4 text-red-600">Konfirmasi Penghapusan</h2>
                        <p class="mb-4 text-sm text-gray-700 dark:text-gray-300">Yakin ingin menghapus soal ini? Tindakan ini tidak bisa dibatalkan.</p>

                        <div class="flex justify-end gap-2">
                        <form action="{{ route('pretest.destroy', $question->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-white px-4 py-2 rounded hover:bg-red-700 bg-amber-600">Ya, Hapus</button>
                        </form>
                        <button @click="showConfirm = false" class="px-4 py-2 rounded bg-green-700 hover:bg-green-900 text-white">Batal</button>
                        </div>
                    </div>
                    </div>
                </div>
                </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <div class="mx-4 my-6">
        </div>
            </table>
        </div>
        <div class="mt-4">
                {{ $questions->links() }}
            </div>
        </div>
        </div>
        <!-- Modal Edit -->
        <div id="editModal" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
    <div class="bg-gray-800 rounded-xl shadow-2xl w-full max-w-xl p-6 relative text-white mb-20 mt-20 max-h-screen overflow-y-auto">
        <h2 class="text-2xl font-semibold mb-6 border-b border-gray-700 pb-2"> Edit Soal</h2>

        <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Pertanyaan -->
            <div>
                <label for="question_text" class="block font-medium mb-1">Pertanyaan</label>
                <textarea name="question_text" id="question_text"
                    class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400 focus:outline-none"
                    rows="3"></textarea>
            </div>

            <!-- Opsi Jawaban -->
            <div>
                <label class="block font-medium mb-2">Opsi Jawaban</label>
                @foreach (['A', 'B', 'C', 'D'] as $i => $label)
                <div class="flex items-center gap-3 mb-3">
                    <input type="radio" name="correct_choice" value="{{ $i }}" id="correct_{{ $i }}"
                        class="text-yellow-400 focus:ring-yellow-500">
                    <label for="correct_{{ $i }}" class="text-sm text-gray-300">Benar</label>
                    <input type="text" name="choices[{{ $i }}][text]" id="choice_{{ $i }}"
                        class="flex-1 bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none"
                        placeholder="Opsi {{ $label }}">
                </div>
                @endforeach
            </div>
           <div>
            <!-- Input File Biasa -->
            <div class="mb-4">
                <label for="image" class="block font-medium mb-2">Upload / Ganti Gambar</label>
                <input type="file" name="image" id="image" 
                    accept="image/*"
                    class="block w-full text-sm text-gray-200 
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-yellow-500 file:text-gray-900
                            hover:file:bg-yellow-600">
            </div>
        </div>

       <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('image');
            const previewImage = document.getElementById('previewImage');

            if (!fileInput || !previewImage) return;

            fileInput.addEventListener('change', () => {
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    if (!file.type.startsWith('image/')) return;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewImage.src = e.target.result;
                        previewImage.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
        </script>


            <!-- Submit -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-700">
                <button type="button" onclick="closeEditModal()"
                    class="px-4 py-2 bg-gray-600 text-gray-200 rounded-lg hover:bg-gray-500 transition">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-yellow-500 text-gray-900 font-semibold rounded-lg hover:bg-yellow-600 transition">
                    Simpan
                </button>
            </div>
        </form>

        <!-- Tombol Close -->
        <button onclick="closeEditModal()"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-200 text-2xl">&times;</button>
    </div>
</div>
        <script>
        function openEditModal(id) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');

            // Sesuaikan dengan route update yang kamu daftarkan
            form.action = `/admin/posttest/update/${id}`;

            // Sesuaikan dengan route editJson yang kamu daftarkan
            fetch(`/admin/posttest/edit/${id}`)
                .then(res => {
                    if (!res.ok) {
                        throw new Error("Gagal ambil data soal");
                    }
                    return res.json();
                })
                .then(data => {
                    // Isi pertanyaan
                    document.getElementById('question_text').value = data.question_text;

                    // Isi pilihan jawaban
                    data.choices.forEach((choice, i) => {
                        document.getElementById(`choice_${i}`).value = choice.choice_text;
                        document.getElementById(`correct_${i}`).checked = choice.is_correct;
                    });

                    // Gambar sebelumnya
                    const preview = document.getElementById('previewImage');
                    if (data.image_path) {
                        preview.src = `/storage/${data.image_path}`;
                        preview.classList.remove('hidden');
                    } else {
                        preview.classList.add('hidden');
                    }

                    modal.classList.remove('hidden');
                })
                .catch(err => {
                    console.error(err);
                    alert("Terjadi kesalahan saat memuat data soal.");
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // Tutup modal jika klik di luar konten
        document.addEventListener('mousedown', function (event) {
            const modal = document.getElementById('editModal');
            const modalContent = modal.querySelector('.bg-gray-800');

            if (!modal.classList.contains('hidden') && !event.target.closest('.bg-gray-800')) {
                closeEditModal();
            }
        });
    </script>

</div>

</div>
