<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tag extends Model
{
    //
     protected $fillable=[
        "doctor_id",
        "date",
        "image",
        "title",
        "publisher",
        "tag",
        "body"
    ];
     public function post()
    {
        return $this->belongsTo(related: post::class);
    }
}
