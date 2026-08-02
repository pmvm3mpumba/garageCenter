<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intervention_garanties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intervention_id')->unique()->constrained('interventions')->cascadeOnDelete();
            $table->integer('duree_garantie_mois')->nullable();
            $table->enum('type_couverture', ['pieces', 'main_oeuvre', 'les_deux']);
            $table->date('date_debut')->nullable();
            $table->date('date_expiration')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intervention_garanties');
    }
};