<?php
// database/migrations/2024_01_01_000008_create_visitors_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade');
            $table->string('visitor_name');
            $table->string('cnic', 15);
            $table->string('phone', 15);
            $table->string('relation')->nullable(); // father, mother, sibling, etc.
            $table->date('visit_date');
            $table->dateTime('check_in');
            $table->dateTime('check_out')->nullable();
            $table->text('purpose')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};