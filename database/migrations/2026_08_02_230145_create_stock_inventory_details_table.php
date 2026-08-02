<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_inventory_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('stock_inventories')->cascadeOnDelete();
            $table->foreignId('piece_id')->constrained('pieces');
            $table->integer('quantite_theorique');
            $table->integer('quantite_reelle');
            $table->integer('ecart')->storedAs('quantite_reelle - quantite_theorique');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_inventory_details');
    }
};
