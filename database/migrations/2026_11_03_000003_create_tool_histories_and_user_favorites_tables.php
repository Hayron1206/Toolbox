<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tool_key', 100);
            $table->json('input_files')->nullable();
            $table->json('options')->nullable();
            $table->string('output_name')->nullable();
            $table->string('output_mime_type', 127)->nullable();
            $table->unsignedBigInteger('output_size')->nullable();
            $table->char('result_token', 64)->nullable();
            $table->string('status', 24)->default('completed');
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'tool_key', 'created_at']);
        });

        Schema::create('user_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tool_key', 100);
            $table->timestamps();

            $table->unique(['user_id', 'tool_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_favorites');
        Schema::dropIfExists('tool_histories');
    }
};
