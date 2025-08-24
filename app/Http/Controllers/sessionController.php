<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class sessionController extends Controller
{
    //
    public function create() {
        return view('login');
    }
      public function store(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            if(Auth::user()->is_active==1)
            {

            $request->session()->regenerate();
            return redirect()->intended('home');
            }
        }
        if(Auth::user()){
            if(Auth::user()->is_active==0)
            {
        return back()->withErrors([
            'email' => 'unexpected error occured.',
        ]);
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
            'password' => 'The provided password do not match our records.',
        ])->onlyInput('email');
    }
            public function toggleStatus($id)
        {
            $user = User::findOrFail($id);
            if($user->is_active==1){
                $user->is_active=0;
            }
            else if($user->is_active==0){
                $user->is_active=1;
            }
            $user->save();

            return redirect()->back()->with('success', 'Status updated successfully');
        }
            public function destroy()
            {
            Auth::logout();
            return redirect('/');
            }
}
