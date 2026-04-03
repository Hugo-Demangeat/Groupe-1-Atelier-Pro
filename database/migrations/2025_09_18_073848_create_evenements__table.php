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
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->string('nomEvenement');
            $table->text('description');
            $table->foreignId('auteur')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('salle')->references('id')->on('salles')->onDelete('cascade');
            $table->datetime('dateDebut');
            $table->datetime('dateFin');
            $table->string('typeEvenement');
            $table->string('publicCible');
            $table->integer('nbPlacesMax');
            $table->boolean('inscriptionRequise');
            $table->string('lienVisio')->nullable();
            $table->string('pdf')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evenements_');
    }
};
