<?php

namespace App\Livewire\Components\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class TableUsers extends Component
{
    use WithPagination;

    public $search = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = User::with('nilai');

        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        $users = $query->paginate(10);

        return view('livewire.components.admin.table-users', [
            'users' => $users,
        ]);
    }
}