<?php

namespace App\Http\Controllers;

use App\Models\patient_profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    //
     public function index(){

       $patients=patient_profile::all();
        return view('admin.patients.index',compact('patients'));

    }
}
