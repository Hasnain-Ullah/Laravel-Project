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
        Schema::create('faculty', function (Blueprint $table) {
            $table->id();
            $table->string('f_name', 35)->comment('Faculty name');
            $table->string('f_gender', 10);
            $table->string('f_email', 25)->unique()->comment('Faculty email');
            $table->string('password');
            $table->string('contact_number', 4)->comment('Contact number');
            $table->json('courses')->comment('Courses assigned to the faculty');
            $table->string('f_level')->comment('Faculty level');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculty');
    }
};
