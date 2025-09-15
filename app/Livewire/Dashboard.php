<?php

namespace App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public $username = '';

    public function mount(){
        $user = auth()->user();
        if ($user) {
            $this->username = $user->name;
        }
    }
    public function render()
    {
        return view('livewire.dashboard',[
            "username" => $this->username,
        ]);
    }
}
