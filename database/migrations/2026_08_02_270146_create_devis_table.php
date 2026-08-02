<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garage_id')->constrained('garages');
            $table->foreignId('diagnostic_id')->nullable()->constrained('diagnostics');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->decimal('main_oeuvre_estimee', 12, 2)->default(0);
            $table->decimal('montant_total_estime', 12, 2)->default(0);
            $table->enum('statut', ['EN_ATTENTE', 'ACCEPTE', 'REFUSE', 'MODIFICATION_DEMANDEE'])->default('EN_ATTENTE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devis');
    }
};