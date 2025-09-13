<?php

namespace App\Livewire\NdiNche;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;


class Welcome extends Component
{

    public $staffid;
    public $password;

    public function render()
    {
        return view('livewire.ndi-nche.welcome');
    }

    public function login()
    {
        // Log::info('Attempting to login staff with ID: '. $this->staffid);

        $validated = $this->validate([
        'staffid' => ['required', 'string'],
        'password' => ['required'],
    ]);


    $credentials = [
        'staffid' => $validated['staffid'],
        'password' => $validated['password'],
    ];

        // Attempt login using the 'staff' guard
    if (Auth::guard('staff')->attempt($credentials)) {
    Auth::shouldUse('staff'); // ✅ good if multiple guards
    session()->regenerate();
    session()->flash('login_message', 'You are logged in!');

    return $this->redirect('/dashboard');

    } else {
        // Failure: show error
        $this->addError('staffid', 'Invalid userid or password.');
    }
    }
}
