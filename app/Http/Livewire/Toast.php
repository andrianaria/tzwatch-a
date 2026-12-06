<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Toast extends Component
{
    public $message;

    // public function show($message)
    // {
    //     $this->message = $message;
    //     $this->dispatchBrowserEvent('show-toast');
    // }

    public function render()
    {
        return view('livewire.toast');
    }
}
