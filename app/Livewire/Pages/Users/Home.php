<?php

namespace App\Livewire\Pages\Users;

use Livewire\Component;

use Livewire\Attributes\Layout;
#[Layout('layouts.app')]
class Home extends Component
{
    public function render()
    {
        $data = [

        ];
        return view('livewire.pages.users.home', $data);
    }
}
