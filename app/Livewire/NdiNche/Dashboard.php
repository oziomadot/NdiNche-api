<?php
namespace App\Livewire\NdiNche;

use Livewire\Component;
use App\Models\Location; // assuming you have a Location model

class Dashboard extends Component
{
    public $locations = [];

    public function mount()
    {
        $this->locations = Location::with('user')->latest()->take(100)->get();
    }

    public function render()
    {
        return view('livewire.ndi-nche.dashboard')->layout("components.layouts.app");
    }
}
