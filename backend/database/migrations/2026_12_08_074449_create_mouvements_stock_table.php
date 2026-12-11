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
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->increments('id_mouvement');
            $table->enum('type_mouvement', ['entree', 'sortie', 'ajustement', 'correction']);
            $table->integer('variation');
            $table->unsignedInteger('stock_apres_mouvement');
            $table->text('motif')->nullable();
            $table->unsignedInteger('id_piece');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_fournisseur')->nullable();
            $table->unsignedInteger('id_utilisation')->nullable()->unique();
            $table->foreign('id_piece')->references('id_piece')->on('pieces')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->foreign('id_fournisseur')->references('id_fournisseur')->on('fournisseurs')->onDelete('set null');
            $table->foreign('id_utilisation')->references('id_utilisation')->on('utilisations_pieces')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
