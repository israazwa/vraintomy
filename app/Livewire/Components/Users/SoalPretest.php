<?php

namespace App\Livewire\Components\Users;

use Livewire\Component;
use App\Models\Soal\soal;
use App\Models\Soal\jawaban;
use App\Models\Nilai;
use App\Models\ModelPageControl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class SoalPretest extends Component
{
    public function mount()
    {
        $status = ModelPageControl::first();

        if (!$status || !$status->pretest_active) {
            session()->flash('error', 'Halaman pre-test sedang tidak aktif. Silakan hubungi admin.');
            return $this->redirectRoute('home', navigate: true);
        }

        $soal = soal::where('tipe', 'pretest')->get();
        if ($soal->isEmpty()) {
            session()->flash('error', 'Soal pre-test belum tersedia. Silakan hubungi admin.');
            return $this->redirectRoute('home', navigate: true);
        }
    }
    public function render()
    {
        $data = [
            'title' => 'Pre Test',
            'soal' => soal::where('tipe', 'pretest')->get()->shuffle(),
        ];


        $userId = Auth::id();

        // Cek status halaman posttest
        $status = ModelPageControl::first();
        if (!$status || !$status->pretest_active) {
            return view('livewire.pages.users.home')->with('error', 'Halaman pre-test sedang tidak aktif. Silakan hubungi admin.');
        }

        // Cek apakah soal tersedia
        if ($data['soal']->isEmpty()) {
            return view('livewire.pages.users.home')->with('error', 'Soal pre-test belum tersedia. Silakan hubungi admin untuk menginput soal terlebih dahulu.');
        }

        $sudahIsi = jawaban::where('user_id', $userId)
            ->where('tipe', 'pretest')
            ->exists();

        if ($sudahIsi) {
            $nilaiPretest = Nilai::where('user_id', $userId)->value('pretest');

            return view('livewire.pages.users.hasil-users', [
                'user' => Auth::user(),
                'title' => "Nilai Pretest",
                'nilai' => $nilaiPretest
            ]);
        }
        return view('livewire.components.users.soal-pretest', $data);
    }
    public $answers = [];

    public function submit()
    {
        $user = Auth::user();

        if (!$user) {
            session()->flash('error', 'Silakan login terlebih dahulu.');
            return redirect()->route('login');
        }


        $userId = $user->id;
        $sudahMengisi = jawaban::where('user_id', $userId)
            ->where('tipe', 'pretest')
            ->exists();

        if ($sudahMengisi) {
            session()->flash('error', 'Anda sudah pernah mengisi pre-test. Jika ingin mengulang, silakan hubungi Admin untuk reset.');
            return redirect()->route('home');
        }

        // Validasi jawaban
        $questionIds = soal::where('tipe', 'pretest')->pluck('id')->toArray();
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
                'tipe' => 'pretest',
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
            ['user_id' => $userId, 'pretest' => $nilai] // data untuk insert/update
        );

        session()->flash('success', "Jawaban pre-test berhasil disimpan! Nilai Anda: $nilai");
        return redirect()->route('home');
    }


}
