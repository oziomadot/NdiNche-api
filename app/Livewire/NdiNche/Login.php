<?php

namespace App\Livewire\NdiNche;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Login extends Component
{

    public $userid;
    public $password;


    public function render()
    {
        return view('livewire.ndi-nche.login')->layout('components.layouts.app');
    }

    public function loginStaff()
        {


        $validated = $this->validate([
        'userid' => ['required', 'string'],
        'password' => ['required'],
    ]);

    $credentials = [
        'userid' => $validated['userid'],
        'password' => $validated['password'],
    ];

        // Attempt login using the 'staff' guard
    if (Auth::guard('staff')->attempt($credentials)) {


         Auth::shouldUse('staff'); // Explicitly set current guard
         session()->regenerate();
          session()->flash('login_message', 'You are logged in!');



        return $this->redirect('/dashboard');
        // return redirect()->to('/dashboard');
    } else {
        // Failure: show error
        $this->addError('userid', 'Invalid userid or password.');
    }
    }

    public function testRedirect()
{

    return redirect('/dashboard');
}


}
