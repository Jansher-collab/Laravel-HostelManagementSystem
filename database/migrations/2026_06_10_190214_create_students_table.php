<?php
// database/migrations/2024_01_01_000002_create_students_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no')->unique();
            $table->string('name');
            $table->string('cnic', 15)->unique();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('phone', 15);
            $table->string('email')->unique();
            $table->text('address');
            $table->string('department');
            $table->date('admission_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};