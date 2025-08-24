<?php

namespace App\Http\Controllers;

use App\Mail\contactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class contactFormController extends Controller
{
    //
    public function store(request $request){

        $messages = [
            'name.required' => 'full name is required',
            'email.required' => 'Do not forget your email address!',
            'email.email' => 'Please provide a valid email address.',
            'message.required' => 'A message is required to submit the form.'
        ];
        $validatedData = $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email',
            'subject'=>'required',
            'message' => 'required|min:10',
        ],$messages);
        Mail::to("OneHealth@example.com")->send(new contactMail($validatedData));
        return redirect('contact');
    }
}

