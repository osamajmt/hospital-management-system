<?php

namespace App\Http\Controllers;

use App\Models\patient_profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class registerdUserController extends Controller
{
    //
    public function create(){
        return view('register');
    }
      public function store(Request $request) {
        $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'emailAddress' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phoneNumber'=> 'required|min:9|max:15|regex:/^[0-9+]+$/',
            'dateOfBirth'=>'required|date|before:today',
        ]);

        $user = User::create([
            'first_name' => $request->firstName,
            'last_name'=> $request->lastName,
            'email' => $request->emailAddress,
            'password' => bcrypt($request->password),
            'phone_number'=>$request->phoneNumber,
            'birth_date'=>$request->dateOfBirth,
             'user_type'=>3,
            'is_active'=>1,
        ]);
        patient_profile::create([
            'user_id'=>$user->id,
            'blood_type'=>$request->bloodType,
            'address'=>$request->address,
            'medical_history'=>$request->medicalHistory,
        ]

        );
         Auth::login($user);
          return redirect('home');
    }
}
