<?php

namespace App\Http\Livewire;

use Livewire\Component;
use NumberFormatter;

class Mystero extends Component
{
    public $WITH_PEXELS = false;

    public $image;
    public $nb_lignes;
    public $nb_colonnes;
    public $longueur;
    public $hauteur;
    public $longueur_case;
    public $hauteur_case;
    public $box_opened;
    public $number_text;
    public $show_grid;

    protected $listeners = ['boxClicked' => 'setBoxMarked'];
    public $IMAGES = [];


    public function mount()
    {
        if($this->WITH_PEXELS) {
            $pexels = new PexelsClient('563492ad6f91700001000001fc445b5459bd4c8e8bda437d4d57531c');
            $response = $pexels->search('fruits');
            $photos = json_decode($response->getBody())->photos;
            foreach ($photos as $photo) {
                $this->IMAGES[] = $photo->src->original;
            }
        } else {
            $tab = scandir(public_path().'/img/mystero');
            foreach($tab as $file)
                if($file[0] != '.')
                    $this->IMAGES[] = '/img/mystero/'.$file;
        }


        shuffle($this->IMAGES);
        $this->image = array_pop($this->IMAGES);
        $this->longueur = 700;
        $this->nb_lignes = 5;
        $this->nb_colonnes = 5;
        $this->box_opened = [];
        $this->number_text = 'Waiting for a box to be opened ...';
        $this->show_grid = true;
    }

    public function setBoxMarked($box) {
        $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        $this->number_text = $box.' : '.$f->format($box);
        $this->box_opened[] = $box;
    }

    public function reveal() {
        $this->show_grid = false;
        $this->number_text = '';
        if(empty($this->IMAGES))
            $this->number_text = 'No more images! Thank you for playing Mystero !';
    }

    public function next() {
        $this->show_grid = true;
        $this->image = array_pop($this->IMAGES);
        $this->box_opened = [];
        $this->number_text = 'Waiting for a box to be opened ...';
    }

    public function render()
    {
        if($this->WITH_PEXELS)
            $imsize = getimagesize($this->image);
        else
            $imsize = getimagesize(public_path().$this->image);
        $this->hauteur = $this->longueur * $imsize[1] / $imsize[0];
        $this->longueur_case = $this->longueur / $this->nb_colonnes;
        $this->hauteur_case = $this->hauteur / $this->nb_lignes;
        return view('livewire.mystero')
            ->extends('layouts.layout')
            ->section('main');
    }
}
