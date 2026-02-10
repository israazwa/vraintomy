<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Soal\soal;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CrudPretest extends Component
{
    use WithPagination;

    public function render()
    {
        $user = Auth::user();

        return view('livewire.components.admin.crud-pretest', [
            'user' => $user,
            'title' => 'Soal Management',
            'questions' => soal::where('tipe', 'pretest')->with('choices')->paginate(5),
            'nama' => $user->name,
            'routeStore' => 'pretest.store',
            'tipe' => 'pretest',
            'routePrefix' => 'pretest',
        ]);
    }

}