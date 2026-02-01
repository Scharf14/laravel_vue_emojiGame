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
        Schema::table('films', function (Blueprint $table) {
            $table->string('short_description')->nullable();
            $table->integer('year_of_production')->nullable();
            $table->decimal('rating')->nullable();
            $table->string('genre')->nullable();
            $table->string('country')->nullable();
            $table->string('original_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('films', function (Blueprint $table) {
            $table->dropColumn('short_description');
            $table->dropColumn('year_of_production');
            $table->dropColumn('rating');
            $table->dropColumn('genre');
            $table->dropColumn('country');
            $table->dropColumn('original_name');
        });
    }
};
