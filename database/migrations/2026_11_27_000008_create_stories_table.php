<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students');
            $table->foreignId('counselor_id')->nullable()->constrained('counselors')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('story_categories')->nullOnDelete();
            $table->string('title', 150);
            $table->text('content');
            $table->boolean('is_anonymous')->nullable();
            $table->enum('status', ['pending', 'in_review', 'resolved', 'closed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
