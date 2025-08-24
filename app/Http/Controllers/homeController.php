<?php

namespace App\Http\Controllers;

use App\Models\appointment;
use App\Models\doctor_profile;
use App\Models\patient_profile;
use App\Models\post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class homeController extends Controller
{
    //
     public function index(){
        if(Auth::id()){
            return $this->redirect();
        }
        else{
            $doctors=doctor_profile::all();
            $posts=post::all();
             $categories = Post::latest()->get();
            return view('user.home',compact('doctors',['posts','categories']));
        }

    }
    public function redirect(){
        if(Auth::id()){
                if(Auth::user()->user_type=='1'){
            // Appointments
            $appointments = appointment::latest()->take(5)->get();
            $appointmentsCount = appointment::all()->count();
            $pendingAppointmentsCount = appointment::where('status','Pending')->count();
            $recentAppointmentsCount = appointment::where('created_at', '>=', now()->subDays(30))->count();

            // Patients
            $patients = patient_profile::latest()->take(5)->get();
            $patientsCount = User::where('user_type', 3)->count();
            $newPatientsCount = User::where('user_type', 3)
                                    ->where('created_at', '>=', today())
                                    ->count();

            // Doctors
           $doctors = doctor_profile::latest()->take(5)->get();
            $doctorsCount = doctor_profile::count();
            $activeDoctorsCount = doctor_profile::whereHas('user', function($query) {
                                        $query->where('is_active', 1);
                                    })->count();

            // Posts
            $posts = Post::latest()->paginate(5, ['*'], 'posts_page');
            $categories = Post::latest()->get();

            return view('admin.home', compact(
                'pendingAppointmentsCount',
                'recentAppointmentsCount',
                'appointments',
                'categories',
                'appointmentsCount',
                'patientsCount',
                'patients',
                'doctors',
                'doctorsCount',
                'posts',
                'newPatientsCount',
                'activeDoctorsCount'
            ));
        }
            else {
                $first_name=Auth::user()->first_name;
                $last_name=Auth::user()->last_name;
                $email=Auth::user()->email;
                $phone=Auth::user()->phone_number;
                $doctors=doctor_profile::all();
                $posts=post::all();
            return view('user.home',compact('doctors',['first_name','last_name','posts','email','phone'])); }
             }
        else{
            return redirect('/login');
        }
    }
     public function search(Request $request)
{
   $search = $request->input('search');


    $user = User::where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%")
                ->get();

    $userIds= $user->pluck('id');

    $doctors = doctor_profile::whereIn('user_id', $userIds)->get();
    $posts = post::where('title', 'like', "%$search%")->get();

    return view('user.searchResults', compact('doctors', 'posts'));}
}
