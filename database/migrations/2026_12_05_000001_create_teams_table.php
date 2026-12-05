<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('game', ['MLBB', 'Valorant', 'PUBG Mobile', 'Dota 2', 'EA FC 26']);
            $table->string('coach')->nullable();
            $table->string('city')->nullable();
            $table->integer('founded_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
