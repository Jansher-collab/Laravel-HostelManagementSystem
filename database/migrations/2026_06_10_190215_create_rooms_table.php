<?php
// database/migrations/2024_01_01_000004_create_rooms_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hostel_block_id')
                  ->constrained('hostel_blocks')
                  ->onDelete('cascade');
            $table->string('room_number');
            $table->integer('capacity')->default(1);
            $table->integer('occupied_beds')->default(0);
            $table->enum('status', ['available', 'full', 'maintenance'])->default('available');
            $table->timestamps();

            $table->unique(['hostel_block_id', 'room_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};