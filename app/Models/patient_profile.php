<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class patient_profile extends Model
{
    //
     protected $fillable = ['user_id', 'blood_type', 'medical_history', 'address'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function appointments()
    {
        return $this->hasMany(appointment::class);
    }
}
