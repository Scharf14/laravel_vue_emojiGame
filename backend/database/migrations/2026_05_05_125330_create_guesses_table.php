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
        Schema::create('guesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('difficults_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('film_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->boolean('is_correct');
            $table->integer('time_to_answer_ms')->unsigned();
            $table->integer('user_exp_at_moment');
            $table->timestamps();
            $table->string('ip_address', 45)->nullable();

            $table->index(['user_id', 'created_at'], 'idx_user_created');
            $table->index(['film_id', 'is_correct'], 'idx_film_correct');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guesses');
    }
};
