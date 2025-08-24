<?php

namespace App\Http\Controllers;

use App\Models\doctor_profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    //

    public function index(){
        if(Auth::user()){
        if(Auth::user()->user_type=='1'){
        $doctors=doctor_profile::all();
        $doctorsCount=doctor_profile::get()->count();
        return view('admin.doctors.index',compact('doctors','doctorsCount'));

          }
          else{
         $doctors = doctor_profile::all();
           $first_name=Auth::user()->first_name;
                $last_name=Auth::user()->last_name;
                $email=Auth::user()->email;
                $phone=Auth::user()->phone_number;

        return view('user.doctors',compact('doctors','first_name','last_name','email','phone'));
          }

        }
        $doctors = doctor_profile::all();
        return view('user.doctors',compact('doctors',));
        }
    public function create(){
        return view('admin.doctors.create');
    }
         public function edit(doctor_profile $doctor)
        {
            return view('admin.doctors.edit', compact('doctor'));
        }


public function store(Request $request)
{

    \Log::info('Store method called', $request->all());
    $validated = $request->validate([
        'first_name' => 'required|max:255',
        'last_name' => 'required|max:255',
        'email' => 'required|email|unique:users',
        'phone_number' => 'required',
        'password' => 'required|confirmed|min:6',
        'profile_image' => 'nullable|image|max:2048',
        'speciality' => 'nullable',
        'room' => 'nullable'
    ]);

    \Log::info('Validation passed', $validated);

    // Handle image upload
    $imagePath = null;

    if ($request->hasFile('profile_image') && $request->file('profile_image')->isValid()) {
        $image = $request->file('profile_image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('doctorimages'), $imageName);
        $imagePath = $imageName;
    } else {
        \Log::error('File upload failed or no file uploaded');
    }

    // Create user
     \Log::info('Creating user');
    $user = User::create([
        'first_name' => $validated['first_name'],
        'last_name' => $validated['last_name'],
        'email' => $validated['email'],
        'phone_number' => $validated['phone_number'],
        'password' => bcrypt($validated['password']),
        'user_type' => 2,
        'is_active'=>1,
        'profile_image' => $imagePath,
    ]);

    // Create doctor profile
    doctor_profile::create([
        'user_id' => $user->id,
        'speciality' => $validated['speciality'] ?? null,
        'room' => $validated['room'] ?? null,
    ]);

     return redirect('/doctors')->with('success', 'Doctor added successfully');
}


//update
    public function update(doctor_profile $doctor,Request $request){
        \Log::info('Store method called', $request->all());
    $validated = $request->validate([
        'first_name' => 'required|max:255',
        'last_name' => 'required|max:255',
        'profile_image' => 'nullable|image|max:2048',
        'speciality' => 'nullable',
        'room' => 'nullable'
    ]);
         $doctor->update([
            'specialty'=>request('specialty'),
            'room'=>request('room'),
         ]
         );
           $imagePath = null;

    if ($request->hasFile('profile_image') && $request->file('profile_image')->isValid()) {
        $image = $request->file('profile_image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('doctorimages'), $imageName);
        $imagePath = $imageName;
    } else {
        \Log::error('File upload failed or no file uploaded');
    }

 \Log::info('Creating user');
    $user = User::update([
        'first_name' => $validated['first_name'],
        'last_name' => $validated['last_name'],

        'phone_number' => $validated['phone_number'],
        'profile_image' => $imagePath,
    ]);


         return redirect('doctors');

    }
    public function destroy(doctor_profile $doctor){
        $doctor->delete();
        return redirect('doctors');
    }
    public function search(request $request){
        $search = $request->input('search');


    $user = User::where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%")
                ->get();

    $userIds= $user->pluck('id');

    $doctors = doctor_profile::whereIn('user_id', $userIds)->get();
        return view('user.doctors',compact('doctors'));
    }
}
