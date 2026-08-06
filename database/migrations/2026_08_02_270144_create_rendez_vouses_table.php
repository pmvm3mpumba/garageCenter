<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    { 
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garage_id')->constrained('garages');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->foreignId('service_id')->nullable()->constrained('services');
            $table->text('probleme_signale')->nullable();
            $table->string('service_souhaite', 150)->nullable();
            $table->dateTime('date_souhaitee')->nullable();
            $table->dateTime('date_confirmee')->nullable();
            $table->enum('statut', ['EN_ATTENTE', 'ACCEPTE', 'REFUSE', 'REPORTE'])->default('EN_ATTENTE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};