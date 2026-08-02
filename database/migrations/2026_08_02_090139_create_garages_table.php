<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('garages', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->string('image_couverture')->nullable(); // On stocke le chemin du fichier (ex: 'garages/covers/defaut.jpg')
            $table->string('adresse', 255)->nullable();
            $table->string('telephone', 30)->nullable();
            $table->string('email', 150)->unique();
            $table->string('responsable', 150)->nullable();
            $table->text('informations_complementaires')->nullable();
            $table->enum('statut', ['ACTIF', 'SUSPENDU', 'DESACTIVE'])->default('DESACTIVE');
            $table->timestamp('date_activation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('garages');
    }
};