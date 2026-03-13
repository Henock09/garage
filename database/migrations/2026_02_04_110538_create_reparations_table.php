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
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicles_id')->constrained('vehicles')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('techniciens_id')->nullable()->constrained('techniciens')->cascadeOnUpdate()->nullOnDelete();
            $table->date('date');
            $table->time('duree_main_oeuvre')->nullable();
            $table->text('objet_reparation');
            $table->integer('cout');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparations');
    }
};
