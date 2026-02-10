<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\soal\jawaban;
use Carbon\Carbon;


class Chart extends Component
{
    public function render()
    {
        // Data nilai per user
        $users = User::with('nilai')->get();

        $labels = $users->pluck('name')->values()->toArray();
        $pretest = $users->map(fn($u) => $u->nilai->pretest ?? 0)->values()->toArray();
        $posttest = $users->map(fn($u) => $u->nilai->posttest ?? 0)->values()->toArray();

        // Data aktivitas per bulan (jumlah user aktif)
        $activity = Jawaban::selectRaw('MONTH(created_at) as bulan, COUNT(DISTINCT user_id) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $bulanLabels = $activity->pluck('bulan')->map(fn($m) => Carbon::create()->month($m)->format('M'))->toArray();
        $bulanData = $activity->pluck('total')->toArray();

        return view('livewire.components.admin.chart', [
            'labels' => $labels,
            'pretest' => $pretest,
            'posttest' => $posttest,
            'bulanLabels' => $bulanLabels,
            'bulanData' => $bulanData,
        ]);
    }

}
