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
        Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->string('nomMateriel');
            $table->foreignId('idTypeMateriel')->references('id')->on('typemateriels')->onDelete('cascade');
            $table->string('reference');
            $table->string('etat');
            $table->text('description');
            $table->string('localisationStockage');
            $table->foreignId('idSalle')->references('id')->on('salles')->onDelete('cascade');
            $table->boolean('disponible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiels');
    }
};
