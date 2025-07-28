<?php

namespace App\Livewire\Client;

use App\Models\MaritalStatus as MaritalStatusModel;
use Livewire\Component;

class MaritalStatus extends Component
{


    public $stateId;
    public $lgaList;


    public function mount()
    {
        $this->response()->json(MaritalStatusModel::all());
    }
    public function render()
    {
        return view('livewire.client.state');
    }


}
