<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\contactFormController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\registerdUserController;
use App\Http\Controllers\sessionController;
use App\Models\doctor;
use App\Models\doctor_profile;
use App\Models\post;
use Illuminate\Support\Facades\Route;


//home
Route::get('/',[homeController::class,'index']);
Route::get('/home',[homeController::class,'index']);
Route::get('/site',function(){
     $first_name=Auth::user()->first_name;
                $last_name=Auth::user()->last_name;
                $email=Auth::user()->email;
                $phone=Auth::user()->phone_number;
                $doctors=doctor_profile::all();
                $posts=post::all();
            return view('user.home',compact('doctors',['first_name','last_name','posts','email','phone'])); }
);
Route::get('/search', [homeController::class, 'search'])->name('search');


//
Route::view('/contact', 'user.contact')->name('contact');
Route::post('/contact', [contactFormController::class,'store'])->name('contact');
Route::get('/aboutUs', function () {
    $doctors = doctor_profile::all();
    return view('user.aboutUs', compact('doctors'));
})->name('about');


//authentication
Route::get('/register',[registerdUserController::class,'create']);
Route::post('/register',[registerdUserController::class,'store']);
Route::get('/login',[sessionController::class,'create']);
Route::post('/login',[sessionController::class,'store']);
Route::post('/logout', [sessionController::class, 'destroy'])->name('logout');

 Route::patch('/users/{id}/toggle-status',  [sessionController::class,'toggleStatus'])->name('users.toggle-status');

//apointments
Route::controller(AppointmentController::class)->group(function () {
    Route::get('/appointments', 'index')->middleware('auth')->name('appointment.index');
    Route::delete('/appointments/{appointment}', 'destroy')->name('appointment.destroy');
    Route::patch('/appointments/{appointment}/confirm', 'approve')->name('appointment.approve');
    Route::patch('/appointments/{appointment}/decline', 'decline')->name('appointment.decline');
    Route::put('/appointments/{appointment}/cancel', 'cancel')->name('appointment.cancel');
    Route::put('/appointments/{appointment}/complete', 'complete')->name('appointment.complete');
    Route::post('/appointment',  'storeAppointment')->name('appointment.store');
     Route::get('/appointments/search', 'search')->name('appointments.search');
});

Route::controller(PostController::class)->group(function () {
    Route::get('/posts', 'index')->name('posts.index');
    Route::get('/post', 'create')->middleware('auth')->name('posts.create');
    Route::post('/post', 'store')->middleware('auth')->name('posts.store');
    Route::get('/posts/{post}', 'show')->name('posts.show');
    Route::get('/editPosts/{post}', 'edit')->name('posts.edit');
    Route::patch( '/posts/{post}', 'update')->name('posts.update');
    Route::delete('/posts/{post}', 'destroy')->name('posts.destroy');
    Route::get('/posts/category/{post}', 'showCategory')->name('posts.category');
    Route::get('/category/{category}', 'showT')->name('posts.categoryFilter');
    Route::get('/posts/search', 'search')->name('posts.search');
});


Route::controller(DoctorController::class)->group(function () {
    Route::get('/ourDoctors', function () {
        $doctors = doctor_profile::all();
        $userData = Auth::check()
            ? ['userName' => Auth::user()->name, 'email' => Auth::user()->email, 'phone' => Auth::user()->phone]
            : [];
        return view('user.doctors', array_merge(['doctors' => $doctors], $userData));
    })->name('doctors.list');

    Route::get('/doctors/search', 'search')->name('doctors.search');
    Route::get('/doctors', 'index')->name('doctors.index');
    Route::get('/doctors/create', 'create')->name('doctors.create');
    Route::post('/doctors', 'store')->name('doctors.store');
    Route::get('/editDoctor/{doctor}', 'edit')->name('doctors.edit');
    Route::put('/doctors/{doctor}', 'update')->name('doctors.update');
    Route::delete('/doctors/{doctor}', 'destroy')->name('doctors.destroy');


});

Route::controller(PatientController::class)->group(function () {
    Route::get('/patients', 'index')->name('patients.index');
    Route::delete('/patients/{patients}', 'destroy')->name('patients.destroy');
});



