<?php

namespace App\Http\Controllers;

use App\Models\appointment;
use App\Models\doctor;
use App\Models\doctor_profile;
use App\Models\User;
use App\Models\patient_profile;
use Auth;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\AssignOp\Concat;

class AppointmentController extends Controller
{
    //

  public function index(Request $request) {
    if (!Auth::check()) {
        return redirect('home');
    }

     $user = Auth::user();
     $statusFilter = $request->query('status', 'All');


    switch ($user->user_type) {
        case '1': // Admin
            $appointments = appointment::all();
            return view('admin.appointments.index', compact('appointments'));

        case '2': // Doctor
            $doctorProfile = doctor_profile::where('user_id', $user->id)->first();

            if (!$doctorProfile) {
                return redirect('home')->with('error', 'Doctor profile not found');
            }

            $query = appointment::where('doctor_id', $doctorProfile->id);
            if ($statusFilter === 'upcoming') {
            $query->where('status', '!=', 'completed')
                ->where('status', '!=', 'canceled')
                ->where('status', '!=', 'declined')
                ->where('date', '>=', now());
                } elseif ($statusFilter === 'completed') {
                    $query->where('status', 'completed');
                } elseif ($statusFilter === 'canceled') {
                    $query->whereIn('status', ['canceled', 'declined']);
                }

            $appointments = $query->with('patient_profile.user')->orderBy('date', 'desc')->get();
            return view('user.appointments', compact('appointments','statusFilter'));

        case '3': // Patient
            $patientProfile = patient_profile::where('user_id', $user->id)->first();

            if (!$patientProfile) {
                return redirect('home')->with('error', 'Patient profile not found');
            }

            $query = appointment::where('patient_id', $patientProfile->id);
              if ($statusFilter === 'upcoming') {
            $query->where('status', '!=', 'completed')
                ->where('status', '!=', 'canceled')
                ->where('status', '!=', 'declined')
                ->where('date', '>=', now());
                } elseif ($statusFilter === 'completed') {
                    $query->where('status', 'completed');
                } elseif ($statusFilter === 'canceled') {
                    $query->whereIn('status', ['canceled', 'declined']);
                }
              $appointments = $query->with('doctor_profile.user')->orderBy('date', 'desc')->get();
            return view('user.appointments', compact('appointments','statusFilter'));

        default:
            return redirect()->back()->with('error', 'Invalid user type');
    }
}
   public function storeAppointment(Request $request){
    $request->validate([
        'doctor' => 'required|exists:doctor_profiles,id',
        'email' => 'email',
        'phoneNumber' => 'required|min:9|max:15|regex:/^[0-9+]+$/',
        'message' => 'nullable|min:20|max:1000',
        'date' => 'required|date|after:today',
    ]);

    $user = Auth::user();

    if ($user->user_type == 3) {
        $patientProfile = patient_profile::where('user_id', $user->id)->first();

        if (!$patientProfile) {
            return back()->with('error', 'Patient profile not found');
        }

        appointment::create([
            "doctor_id" => $request->doctor,
            "patient_id" => $patientProfile->id,
            "email" => Auth::user()->email,
            "date" => $request->date,
            "phoneNumber" => $request->phoneNumber,
            "message" => $request->message,
            "status" => "Pending",
        ]);
    }
    else {
        return back()->with('error', 'Invalid user type for appointment creation');
    }

    return redirect()->back()->with('message', 'Appointment created successfully');
}


    public function destroy( appointment $appoint){

    $appoint->delete();
       return redirect()->back();
    }
    public function approve(appointment $appointment){
     $appointment->update([
        'status'=>'approved'
     ]);
     return redirect()->back();
    }
    public function cancel(appointment $appointment){
         if (now()->diffInHours($appointment->date) < 24) {
            return back()->with('error', 'Cannot cancel within 24 hours of appointment');
        }

        $appointment->update([
            'status'=>'canceled'
         ]);
        return redirect()->back()->with('warning', 'Appointment canceled successfully');
    }
     public function decline(appointment $appointment){
        $appointment->update([
            'status'=>'declined'
         ]);
         return redirect()->back()->with('warning', 'Appointment declined successfully');
    }
  public function complete(appointment $appointment) {
    $appointment->update(['status' => 'completed']);
    return redirect()->back()->with('success', 'Appointment marked as completed');
}
     public function search(Request $request)
{
  if (!Auth::check()) {
        return redirect('home');
    }

     $user = Auth::user();
     $statusFilter = $request->query('status', 'All');


    switch ($user->user_type) {
        case '1': // Admin
            $appointments = appointment::all();
            return view('admin.appointments.index', compact('appointments'));

        case '2': // Doctor
            $doctorProfile = doctor_profile::where('user_id', $user->id)->first();

            if (!$doctorProfile) {
                return redirect('home')->with('error', 'Doctor profile not found');
            }

            $query = appointment::where('doctor_id', $doctorProfile->id);
            if ($statusFilter === 'upcoming') {
            $query->where('status', '!=', 'completed')
                ->where('status', '!=', 'canceled')
                ->where('status', '!=', 'declined')
                ->where('date', '>=', now());
                } elseif ($statusFilter === 'completed') {
                    $query->where('status', 'completed');
                } elseif ($statusFilter === 'canceled') {
                    $query->whereIn('status', ['canceled', 'declined']);
                }

            $appointments = $query->with('patient_profile.user')->orderBy('date', 'desc')->get();
            return view('user.appointments', compact('appointments','statusFilter'));

        case '3': // Patient
            $patientProfile = patient_profile::where('user_id', $user->id)->first();

            if (!$patientProfile) {
                return redirect('home')->with('error', 'Patient profile not found');
            }

            $query = appointment::where('patient_id', $patientProfile->id);
              if ($statusFilter === 'upcoming') {
            $query->where('status', '!=', 'completed')
                ->where('status', '!=', 'canceled')
                ->where('status', '!=', 'declined')
                ->where('date', '>=', now());
                } elseif ($statusFilter === 'completed') {
                    $query->where('status', 'completed');
                } elseif ($statusFilter === 'canceled') {
                    $query->whereIn('status', ['canceled', 'declined']);
                }

            $search = $request->input('search');
            $appointments = $query->with('doctor_profile.user')->orderBy('date', 'desc')->get();
            $user = User::where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%")
                ->get();

            $userIds= $user->pluck('id');

            $doctors = doctor_profile::whereIn('user_id', $userIds)->get();
            $patients = patient_profile::whereIn('user_id', $userIds)->get();
            $doctorsIds= $doctors->pluck('id');
            $patientsIds= $patients->pluck('id');

            $appointments=$appointments->whereIn('doctor_id',$doctorsIds);
            if(count($appointments)==0){
                $appointments=$appointments->whereIn('patient_id',$patientsIds);
            }
            return view('user.appointments', compact('appointments','statusFilter'));

        default:
            return redirect()->back()->with('error', 'Invalid user type');
    }


}
}
