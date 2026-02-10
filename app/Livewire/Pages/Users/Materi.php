<?php

namespace App\Livewire\Pages\Users;

use Livewire\Component;


use Livewire\Attributes\Layout;
#[Layout('layouts.app')]
class Materi extends Component
{
    public function render()
    {
        return view('livewire.pages.users.materi');
    }
}
