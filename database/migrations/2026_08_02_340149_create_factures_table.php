<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garage_id')->constrained('garages')->cascadeOnDelete();
            $table->foreignId('intervention_id')->constrained('interventions');
            $table->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete(); // Corrigé vers users
            $table->decimal('sous_total_pieces', 12, 2)->default(0);
            $table->decimal('sous_total_main_oeuvre', 12, 2)->default(0);
            $table->decimal('montant_taxes', 12, 2)->default(0);
            $table->decimal('montant_total', 12, 2);
            $table->boolean('statut')->default(false); // false = non payée, true = payée
            $table->timestamp('date_emission')->useCurrent();
            $table->string('numero_recu', 50)->nullable()->unique();
            $table->timestamp('date_paiement')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
