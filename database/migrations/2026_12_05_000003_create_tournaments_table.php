<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('game', ['MLBB', 'Valorant', 'PUBG Mobile', 'Dota 2', 'EA FC 26']);
            $table->decimal('prize_pool', 10, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['pendaftaran', 'berlangsung', 'selesai'])->default('pendaftaran');
            $table->integer('max_teams')->default(8);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
