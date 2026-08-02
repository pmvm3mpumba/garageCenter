<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->foreignId('garage_id')->constrained('garages')->cascadeOnDelete();
            $table->string('numero_facture', 50)->unique();
            $table->decimal('montant', 12, 2);
            $table->enum('statut', ['EN_ATTENTE', 'PAYEE', 'ANNULEE'])->default('EN_ATTENTE');
            $table->timestamp('date_emission')->useCurrent();
            $table->timestamp('date_paiement')->nullable();
            $table->string('numero_recu', 50)->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_invoices');
    }
};