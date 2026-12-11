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
        Schema::create('pieces', function (Blueprint $table) {
            $table->increments('id_piece');
            $table->string('reference_piece', 100)->unique();
            $table->string('nom_piece', 80);
            $table->string('categorie_piece', 80)->nullable();
            $table->unsignedInteger('prix_achat_piece');
            $table->unsignedInteger('prix_vente_piece');
            $table->unsignedInteger('quantite_stock')->default('0');
            $table->unsignedInteger('seuil_alerte');
            $table->string('unite', 30);
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->unsignedInteger('id_fournisseur')->nullable();
            $table->foreign('id_fournisseur')->references('id_fournisseur')->on('fournisseurs')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pieces');
    }
};
