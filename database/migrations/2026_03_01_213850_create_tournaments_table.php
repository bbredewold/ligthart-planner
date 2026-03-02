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
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->date('date');
            $table->time('start_time');
            $table->unsignedInteger('max_teams')->nullable();
            $table->unsignedInteger('match_duration_minutes')->default(15);
            $table->unsignedInteger('break_duration_minutes')->default(5);
            $table->unsignedInteger('teams_advancing_per_pool')->default(1);
            $table->string('status')->default('draft');
            $table->uuid('registration_token')->unique();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
