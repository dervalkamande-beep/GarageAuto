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
        Schema::create('lignes_facture', function (Blueprint $table) {
            $table->increments('id_ligne');
            $table->unsignedInteger('ordre');
            $table->enum('type', ['pieces', 'main oeuvre']);
            $table->string('designation');
            $table->unsignedInteger('quantite');
            $table->unsignedInteger('prix_unitaire');
            $table->unsignedInteger('total_ligne');
            $table->unsignedInteger('id_facture');
            $table->unsignedInteger('id_piece')->nullable();
            $table->foreign('id_facture')->references('id_facture')->on('factures')->onDelete('cascade');
            $table->foreign('id_piece')->references('id_piece')->on('pieces')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lignes_facture');
    }
};
