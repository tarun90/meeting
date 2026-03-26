<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qa_responses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 180);
            $table->string('organisation', 180)->nullable();
            $table->unsignedTinyInteger('question_index');
            $table->unsignedTinyInteger('selected_option');
            $table->boolean('correct')->default(false);
            $table->timestamps();

            $table->index('email');
            $table->index('question_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qa_responses');
    }
};
