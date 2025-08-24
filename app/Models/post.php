<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    //
      use HasFactory;
    protected $fillable=[
        "doctor_id",
        "category_id",
        "date",
        "image",
        "title",
        "publisher",
        "tag",
        "body"
    ];
   public function doctor_profile()
{
    return $this->belongsTo(doctor_profile::class, 'doctor_id');
    }
 
     public function category() // Singular method name
{
    return $this->belongsTo(Category::class, 'category_id');
}

}
