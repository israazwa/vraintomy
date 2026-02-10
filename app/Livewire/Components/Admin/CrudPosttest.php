<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Soal\soal;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CrudPosttest extends Component
{
    public function render()
    {
        $data = [
            'user' => Auth::user(),
            'title' => 'Soal Management',
            'questions' => soal::where('tipe', 'posttest')->with('choices')->paginate(5),
            'nama' => Auth::user()->name,
            'routeStore' => 'questions.store',
            'tipe' => 'posttest',
            'routePrefix' => 'posttest',
        ];
        return view('livewire.components.admin.crud-posttest', $data);
    }
}
