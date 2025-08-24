<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class doctor_profile extends Model
{
    //
      use HasFactory;
    protected $fillable = ['user_id', 'speciality', 'room'];

    public function user()
    {
    return $this->belongsTo(User::class);
    }
      public function appointments()
    {
        return $this->hasMany(appointment::class);
    }
    public function posts()
{
    return $this->hasMany(Post::class, 'doctor_id');
}
}
