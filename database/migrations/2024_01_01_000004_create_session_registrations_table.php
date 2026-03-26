<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 150)->nullable();
            $table->string('email', 180)->nullable();
            $table->timestamps();

            $table->index('session_id');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_registrations');
    }
};
