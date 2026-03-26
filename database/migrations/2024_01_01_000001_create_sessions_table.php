<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('speaker');
            $table->enum('day', ['may25', 'may26', 'may27', 'may28', 'may29']);
            $table->enum('type', ['keynote', 'panel', 'workshop', 'breakout']);
            $table->time('time_start');
            $table->time('time_end');
            $table->string('room', 100);
            $table->unsignedInteger('responses')->default(0);
            $table->timestamps();

            $table->index('day');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
