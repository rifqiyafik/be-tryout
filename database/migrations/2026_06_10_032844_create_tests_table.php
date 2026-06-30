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
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_category_id')->constrained('exam_categories')->cascadeOnDelete();
            $table->foreignId('question_category_id')->nullable()->constrained('question_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type'); // simulasi, latihan
            $table->string('scoring_system')->default('standard'); // standard, tkp, irt, penalty
            $table->text('description')->nullable();
            $table->integer('duration_minutes');
            $table->integer('max_attempts')->default(1);
            $table->integer('total_questions');
            $table->timestamp('start_time')->nullable(); // Untuk Live Tryout Akbar
            $table->timestamp('end_time')->nullable(); // Untuk Live Tryout Akbar
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
