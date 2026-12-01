<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guidances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students');
            $table->foreignId('teacher_id')->constrained('teachers');
            $table->enum('record_type', ['student_report', 'rayon_guidance'])->default('rayon_guidance');
            $table->string('guidance_type', 100)->nullable();
            $table->text('summary');
            $table->foreignId('counselor_id')->nullable()->constrained('counselors')->nullOnDelete();
            $table->text('counselor_notes')->nullable();
            $table->enum('status', ['pending', 'in_review', 'in_progress', 'completed', 'closed'])->default('pending');
            $table->dateTime('guidance_date')->nullable()->useCurrent();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guidances');
    }
};
