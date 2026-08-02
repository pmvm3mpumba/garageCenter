<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->enum('owner_type', ['USER', 'GARAGE', 'PLATFORM']);
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('code', 30)->nullable(); // ESCROW, REVENUE pour PLATFORM
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('currency', 10)->default('USD');
            $table->enum('status', ['ACTIF', 'SUSPENDU'])->default('ACTIF');
            $table->timestamps();

            $table->index(['owner_type', 'owner_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};