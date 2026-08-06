<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pieces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garage_id')->constrained('garages')->cascadeOnDelete();
            $table->string('reference', 100)->nullable();
            $table->string('nom', 150);
            $table->string('unite', 20)->default('unite');
            $table->decimal('prix_unitaire', 12, 2)->default(0);
            $table->integer('quantite_stock')->default(0);
            $table->integer('seuil_minimal')->default(0);
            $table->integer('duree_garantie_mois')->nullable();
            $table->timestamps();
        });
    } 

    public function down(): void
    {
        Schema::dropIfExists('pieces');
    }
};