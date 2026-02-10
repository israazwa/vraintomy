<?php

namespace App\Livewire\Pages\Admin;

use Livewire\Component;
use App\Models\User;
use Livewire\Attributes\Layout;
#[Layout('layouts.app')]
class Detail extends Component
{
    public $userId;
    public $tipe;
    public $user;
    public $jawabanTipe;

    public function mount($id, $tipe = 'pretest')
    {
        $this->userId = $id;
        $this->tipe = $tipe;

        $this->loadData();
    }

    public function loadData()
    {
        $this->user = User::with(['jawaban.question', 'jawaban.choice'])
            ->findOrFail($this->userId);

        $this->jawabanTipe = $this->user->jawaban->where('tipe', $this->tipe);
    }

    public function render()
    {
        return view('livewire.pages.admin.detail');
    }
}

