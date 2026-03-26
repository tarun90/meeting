<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('speakers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('title', 255);
            $table->string('country', 100);
            $table->string('country_flag', 10)->nullable();
            $table->string('avatar_bg', 80)->nullable();  // CSS color string
            $table->unsignedSmallInteger('sort_order')->default(99);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('speakers');
    }
};
