<?php

namespace App\Livewire\Principal;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.principal')]
#[Title('Principal Dashboard · TMERC')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.principal.dashboard');
    }
}
