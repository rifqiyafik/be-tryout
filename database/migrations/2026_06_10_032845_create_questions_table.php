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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_category_id')->constrained('exam_categories')->cascadeOnDelete();
            $table->foreignId('question_category_id')->constrained('question_categories')->cascadeOnDelete();
            $table->text('question_text');
            $table->string('question_image')->nullable();
            $table->text('explanation_text')->nullable(); // Fitur Pembahasan
            $table->string('explanation_video_url')->nullable(); // Fitur Video Pembahasan Pro
            $table->string('difficulty')->default('medium');
            $table->integer('score')->default(5);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
