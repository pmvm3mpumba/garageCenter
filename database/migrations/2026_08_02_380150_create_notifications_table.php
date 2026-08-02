<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('garage_id')->nullable()->constrained('garages')->nullOnDelete();
            $table->string('type_notification', 50);
            $table->string('titre', 150)->nullable();
            $table->text('message');
            $table->boolean('lu')->default(false);
            $table->boolean('envoye_par_email')->default(false);
            $table->string('entite_type', 50)->nullable();
            $table->unsignedBigInteger('entite_id')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'lu']);
            $table->index('garage_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};