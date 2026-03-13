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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('immatriculation')->unique('required');
            $table->string('marque');
            $table->string('modele');
            $table->string('couleur')->nullable();
            $table->year('annee')->nullable();
            $table->integer('kilometrage')->nullable();
            $table->string('carosserie')->nullable();
            $table->string('energie')->nullable();
            $table->string('boite')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
