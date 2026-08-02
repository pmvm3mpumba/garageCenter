<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnostics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garage_id')->constrained('garages');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous');
            $table->unsignedBigInteger('reclamation_garantie_id')->nullable(); // Relation ajoutée plus tard
            $table->text('constat')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnostics');
    }
};