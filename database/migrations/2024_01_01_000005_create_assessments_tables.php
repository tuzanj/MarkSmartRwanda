<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users');
            $table->foreignId('subject_id')->constrained();
            $table->foreignId('class_room_id')->constrained();
            $table->string('title');
            $table->string('term'); // Term 1, Term 2, etc.
            $table->integer('total_marks');
            $table->text('instructions')->nullable();
            $table->string('question_paper_path')->nullable();
            $table->timestamps();
        });

        Schema::create('assessment_rubrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->onDelete('cascade');
            $table->json('rubric_data'); // Structured rubric: questions, expected answers, marks
            $table->integer('version')->default(1);
            $table->boolean('is_locked')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_rubrics');
        Schema::dropIfExists('assessments');
    }
};
