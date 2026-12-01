<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_tokens', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['rayon', 'counselor', 'teacher']);
            $table->string('token_hash', 255)->unique();
            $table->string('token_hint', 12)->nullable();
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->dateTime('expires_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // Add FK on users.registration_token_id now that registration_tokens exists
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('registration_token_id')->references('id')->on('registration_tokens')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['registration_token_id']);
        });
        Schema::dropIfExists('registration_tokens');
    }
};
