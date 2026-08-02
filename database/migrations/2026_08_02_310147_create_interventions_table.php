<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garage_id')->constrained('garages')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->nullOnDelete();
            $table->enum('type_intervention', ['PLANIFIEE', 'DIRECTE', 'GARANTIE']);
            $table->foreignId('devis_id')->nullable()->constrained('devis')->nullOnDelete();
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->nullOnDelete();
            $table->unsignedBigInteger('reclamation_garantie_id')->nullable();
            $table->foreignId('intervention_origine_id')->nullable()->constrained('interventions')->nullOnDelete();
            $table->dateTime('date_planifiee')->nullable();
            $table->integer('duree_estimee_minutes')->nullable();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->integer('temps_reel_minutes')->nullable();
            $table->text('travaux_effectues')->nullable();
            $table->text('observations_techniques')->nullable();
            $table->enum('statut', ['PLANIFIEE', 'EN_COURS', 'TERMINEE', 'ANNULEE'])->default('PLANIFIEE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};