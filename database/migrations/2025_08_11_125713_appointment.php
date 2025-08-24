<?php

use App\Models\doctor_profile;
use App\Models\patient_profile;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        Schema::create('appointments', callback: function (Blueprint $table) {
          $table->id();
             $table->foreignIdFor(doctor_profile::class,'doctor_id');  // FK to doctor
             $table->foreignIdFor(patient_profile::class,'patient_id')->nullable() ; // FK to patient
            $table->string('email')->nullable();
            $table->string('phone_Number')->nullable();
            $table->string('date')->nullable();
            $table->string('status')->nullable();
            $table->string('message')->nullable();
            $table->timestamps();
    });
  }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
