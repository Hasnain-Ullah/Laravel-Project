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
        Schema::create('faculty_records', function (Blueprint $table) {
            $table->id();
            $table->string("faculty_name",60);
            $table->string("faculty_gender",60);
            $table->string("faculty_email",90)->unique();
            $table->string("password",220)->comment("User Password");
            $table->string("faculty_contact_number",60);
            $table->string("assign_courses",200);
            $table->string("faculty_level",60);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculty_records');
    }
};
