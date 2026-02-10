<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;
use App\Models\ModelPageControl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class FeatureCtrl extends Component
{
    use WithPagination;

    public $status;

    public function mount()
    {
        // Ambil status, buat default jika belum ada
        $this->status = ModelPageControl::first();
        if (!$this->status) {
            $this->status = ModelPageControl::create([
                'pretest_active' => true,
                'postest_active' => true,
                '3d_active' => true,
                'main_active' => true,
            ]);
        }
    }

    public function toggle($field)
    {
        $this->status->update([
            $field => !$this->status->$field
        ]);
        $this->status->refresh();
        $this->dispatch('notify', message: 'Status halaman diperbarui');
    }

    public function render()
    {
        $users = User::with('nilai')->paginate(5);

        return view('livewire.components.admin.feature-ctrl', [
            'status' => $this->status,
            'users' => $users,
            'user' => Auth::user(),
            'title' => 'Page Management',
        ]);
    }
}