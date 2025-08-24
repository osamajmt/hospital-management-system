<?php

use App\Models\category;
use App\Models\doctor;
use App\Models\doctor_profile;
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

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(doctor_profile::class,'doctor_id'); // FK to doctor_profiles
            $table->string('title');
            $table->foreignIdFor(category::class,'category_id');
            $table->text('body');
            $table->string('image')->nullable();
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
