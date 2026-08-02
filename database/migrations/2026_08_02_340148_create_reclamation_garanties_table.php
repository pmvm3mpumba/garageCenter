<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamations_garanties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garage_id')->constrained('garages')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('intervention_origine_id')->constrained('interventions')->cascadeOnDelete();
            $table->text('motif');
            $table->enum('decision', ['en_attente', 'acceptee', 'refusee'])->default('en_attente');
            $table->enum('couverture', ['totale', 'partielle', 'refusee'])->nullable();
            $table->foreignId('intervention_resultante_id')->nullable()->constrained('interventions')->nullOnDelete();
            $table->text('motif_refus')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamations_garanties');
    }
};