<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('nom', 100);
        $table->string('prenom', 100)->nullable();
        $table->string('email', 150)->unique();
        $table->string('telephone', 30)->nullable();
        $table->string('password');
        $table->boolean('is_superuser')->default(false);
        $table->enum('statut', ['ACTIF', 'SUSPENDU'])->default('ACTIF');
        $table->rememberToken();
        $table->timestamps();
    });
}
};
