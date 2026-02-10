<?php

namespace App\Livewire\Components\Users;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;


// use Livewire\Attributes\Layout;
// #[Layout('layouts.app')]
class Hero extends Component
{
    public function render()
    {
        $data = [
            'nama' => auth::user()->name ?? 'Guest User',
        ];
        return view('livewire.components.users.hero', $data);
    }
}
