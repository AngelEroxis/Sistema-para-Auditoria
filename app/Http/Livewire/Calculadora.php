<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Calculadora extends Component
{
    public $cant=4;

    public function mount()
    {
        $this->cant=4;
    }
    public function render()
    {
        return view('livewire.calculadora');
    }
    public function Saluda(){
        $this->cant = 54;
    }
    public function aumentar()
    {
        $this->cant++;
    }
    public function disminuir()
    {
        $this->cant--;
    }
}
