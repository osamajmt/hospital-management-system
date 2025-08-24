<?php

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


       Schema::create('doctor_profiles', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id')->unique(); // FK to users
        $table->string('speciality')->nullable();
        $table->string('room')->nullable();
        $table->string('address')->nullable();
        $table->timestamps();

         $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
