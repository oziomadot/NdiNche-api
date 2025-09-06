<?php

namespace App\Livewire;

use Livewire\Component;

class DistressAlert extends Component
{

    public $latitude;
    public $longitude;
    public $userId;

    public function render()
    {
        return view('livewire.distress-alert');
    }

    public function distressAlert()
    {
        $this->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',

        'userId' => 'required|exists:users,id',
    ]);

    DistressAlert::create([
        'user_id' => $this->userId,
        'lat' => $this->latitude,
        'lng' => $this->longitude,
    ]);

    }
}
