<?php

namespace App\Livewire\Pages\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Soal\soal;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')]
class PretestAd extends Component
{
    use WithPagination;

    // agar pagination tetap di dark mode Tailwind
    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $data = [
            'user' => Auth::user(),
            'title' => 'Soal Management',
            'questions' => soal::where('tipe', 'pretest')->with('choices')->paginate(5),
            'nama' => Auth::user()->name,
            'routeStore' => 'questions.store',
            'tipe' => 'pretest',
            'routePrefix' => 'questions',
        ];
        return view('livewire.pages.admin.pretest-ad', $data);
    }
}