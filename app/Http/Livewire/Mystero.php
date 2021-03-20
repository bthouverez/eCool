<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Mystero extends Component
{
    public $image;
    public $nb_lignes;
    public $nb_colonnes;
    public $longueur;
    public $hauteur;

    public function mount()
    {
        $this->image = '/img/mystero/lion.jpg';
        $this->nb_lignes = 5;
        $this->nb_colonnes = 5;
        $this->longueur = 700;
        $this->hauteur = 450;
    }


    public function render()
    {
        return view('livewire.mystero');
    }
}
