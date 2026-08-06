<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->enum('type_periode', ['mensuel', 'trimestriel', 'annuel']);
            $table->integer('duree_jours');
            $table->decimal('prix', 12, 2);
            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);
            $table->integer('max_fournisseur')->nullable();
            $table->integer('max_pieces')->nullable();
            $table->integer('max_services')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
