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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->constrained()->restrictOnDelete();
            $table->string('student_number', 40);
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('preferred_name', 100)->nullable();
            $table->string('gender', 40)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('education_level', 20);
            $table->string('grade_or_program', 120);
            $table->date('admission_date');
            $table->string('status', 20)->default('active');
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('guardian_name', 200)->nullable();
            $table->string('guardian_email')->nullable();
            $table->string('guardian_phone', 40)->nullable();
            $table->timestamps();

            $table->unique(['campus_id', 'student_number']);
            $table->index(['campus_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
