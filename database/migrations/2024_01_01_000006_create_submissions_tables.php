<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users');
            $table->string('status')->default('pending'); // pending, processing, marked, published
            $table->decimal('obtained_marks', 8, 2)->nullable();
            $table->text('teacher_feedback')->nullable();
            $table->timestamps();
        });

        Schema::create('submission_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->integer('page_number')->nullable();
            $table->text('extracted_text')->nullable(); // For OCR MVP
            $table->timestamps();
        });

        Schema::create('question_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->string('question_number');
            $table->decimal('marks_awarded', 8, 2);
            $table->text('ai_explanation')->nullable();
            $table->string('confidence_level')->nullable(); // High, Medium, Low
            $table->boolean('needs_review')->default(false);
            $table->text('teacher_correction')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained();
            $table->string('action'); // e.g., "modified_mark"
            $table->morphs('target'); // target_type, target_id
            $table->json('details')->nullable(); // old_value, new_value
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('question_scores');
        Schema::dropIfExists('submission_files');
        Schema::dropIfExists('submissions');
    }
};
