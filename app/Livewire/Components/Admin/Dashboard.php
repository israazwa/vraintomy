<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Nilai;
use App\Models\ModelPageControl;
use App\Models\Soal\soal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Dashboard extends Component
{
    use WithPagination;

    public $labels = [];
    public $pretest = [];
    public $posttest = [];
    public $aktif;
    public $totalp;
    public $allActive;
    public $user;
    public $tipe = 'pretest'; // default tipe

    public function mount()
    {
        $nilai = Nilai::with('user')->get();

        $this->labels = $nilai->map(fn($n) => $n->user->name)->toArray();
        $this->pretest = $nilai->pluck('pretest')->toArray();
        $this->posttest = $nilai->pluck('posttest')->toArray();

        $this->user = Auth::user();
        $status = ModelPageControl::first();

        $adaPretest = soal::where('tipe', 'pretest')->exists();
        $adaPosttest = soal::where('tipe', 'posttest')->exists();

        $this->allActive = $status &&
            $status->pretest_active && $adaPretest &&
            $status->postest_active && $adaPosttest &&
            $status->{'3d_active'} &&
            $status->main_active;

        $this->totalp = User::count();
        $activeThreshold = Carbon::now()->subMinutes(15)->timestamp;

        $this->aktif = DB::table('sessions')
            ->where('last_activity', '>=', $activeThreshold)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');
    }

    public function render()
    {
        $users = User::with(['jawaban.choice'])->paginate(10);

        $transformed = $users->getCollection()->map(function ($user) {
            $jawabanTipe = $user->jawaban->where('tipe', $this->tipe);
            $jawabanBenar = $jawabanTipe->filter(fn($j) => $j->choice && $j->choice->is_correct)->count();

            return [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'jumlah_jawaban' => $jawabanTipe->count(),
                'jawaban_benar' => $jawabanBenar,
                'nilai' => $jawabanTipe->count() > 0
                    ? round(($jawabanBenar / $jawabanTipe->count()) * 100)
                    : 0,
            ];
        });
        $data = [
            'title' => 'Admin Page',
            'labels' => $this->labels,
            'pretest' => $this->pretest,
            'posttest' => $this->posttest,
            'aktif' => $this->aktif,
            'totalp' => $this->totalp,
            'allActive' => $this->allActive,
            'user' => $this->user,
            'users' => $users,
            'transformed' => $transformed,
        ];

        return view('livewire.components.admin.dashboard', $data);
    }
}