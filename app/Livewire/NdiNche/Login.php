<?php

namespace App\Livewire\NdiNche;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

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
Log::info('Attempting to login staff with ID: '. $this->staffid);

        $validated = $this->validate([
        'staffid' => ['required', 'string'],
        // 'password' => ['required'],
    ]);


    $credentials = [
        'staffid' => $validated['staffid'],
        // 'password' => $validated['password'],
    ];

        // Attempt login using the 'staff' guard
    if (Auth::guard('staff')->attempt($credentials)) {

        //  Auth::guard('staff')->login($staff);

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
