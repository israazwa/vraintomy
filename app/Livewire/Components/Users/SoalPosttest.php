<?php

namespace App\Livewire\Components\Users;

use Livewire\Component;
use App\Models\Soal\soal;
use App\Models\Soal\jawaban;
use App\Models\Nilai;
use App\Models\ModelPageControl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SoalPosttest extends Component
{
    public function render()
    {
        $data = [
            'title' => 'Post Test',
            'soal' => soal::where('tipe', 'posttest')->get()->shuffle(),
        ];

        $userId = Auth::id();

        // Cek status halaman posttest
        $status = ModelPageControl::first();
        if (!$status || !$status->postest_active) {
            return view('livewire.pages.users.home')->with('error', 'Halaman post-test sedang tidak aktif. Silakan hubungi admin.');
        }

        // Cek apakah soal tersedia
        if ($data['soal']->isEmpty()) {
            return view('livewire.pages.users.home')->with('error', 'Soal post-test belum tersedia. Silakan hubungi admin untuk menginput soal terlebih dahulu.');
        }


        $sudahIsi = jawaban::where('user_id', $userId)
            ->where('tipe', 'posttest')
            ->exists();

        if ($sudahIsi) {
            $nilaiPosttest = Nilai::where('user_id', $userId)->value('posttest');

            return view('livewire.pages.users.hasil-users', [
                'user' => Auth::user(),
                'title' => "Nilai Posttest",
                'nilai' => $nilaiPosttest
            ]);
        }
        return view('livewire.components.users.soal-posttest', $data);
    }
    public $answers = []; // array untuk menampung jawaban user

    public function submit()
    {
        $user = Auth::user();

        if (!$user) {
            session()->flash('error', 'Silakan login terlebih dahulu.');
            return redirect()->route('login');
        }

        // Cek status posttest

        $userId = $user->id;
        $sudahMengisi = jawaban::where('user_id', $userId)
            ->where('tipe', 'posttest')
            ->exists();

        if ($sudahMengisi) {
            session()->flash('error', 'Anda sudah pernah mengisi post-test. Jika ingin mengulang, silakan hubungi Admin untuk reset.');
            return redirect()->route('home');
        }

        // Validasi jawaban
        $questionIds = soal::where('tipe', 'posttest')->pluck('id')->toArray();
        $answeredIds = array_keys($this->answers ?? []);
        $missing = array_diff($questionIds, $answeredIds);

        if (count($missing) > 0) {
            session()->flash('error', 'Masih ada pertanyaan yang belum dijawab. Silakan lengkapi semua jawaban.');
            return;
        }

        // Hitung nilai
        $benar = 0;
        foreach ($this->answers as $questionId => $choiceId) {
            $question = soal::with('choices')->find($questionId);
            $choice = $question->choices->where('id', $choiceId)->first();

            // Simpan jawaban
            jawaban::create([
                'user_id' => $userId,
                'question_id' => $questionId,
                'choice_id' => $choiceId,
                'tipe' => 'posttest',
            ]);

            // Cek benar/salah
            if ($choice && $choice->is_correct) {
                $benar++;
            }
        }

        $total = count($questionIds);
        $nilai = round(($benar / $total) * 100); // skor dalam persen

        // Simpan ke tabel nilai
        Nilai::updateOrCreate(
            ['user_id' => $userId], // kondisi pencarian
            ['user_id' => $userId, 'posttest' => $nilai] // data untuk insert/update
        );

        session()->flash('success', "Jawaban post-test berhasil disimpan! Nilai Anda: $nilai");
        return redirect()->route('home');
    }
}