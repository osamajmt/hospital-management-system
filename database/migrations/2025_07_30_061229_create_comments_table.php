<?php

use App\Models\doctor;
use App\Models\doctor_profile;
use App\Models\post;
use App\Models\User;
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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(post::class,'post_id')->nullable(); // FK to posts
             $table->foreignIdFor(doctor_profile::class,'doctor_id')->nullable(); // FK to doctor_profile
            $table->string('body');
            $table->date('date');
            $table->timestamps();
            // $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
            // $table->foreign('doctor_id')->references('id')->on('doctor_profiles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
