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
        Schema::create('paiements', function (Blueprint $table) {
            $table->increments('id_paiement');
            $table->unsignedInteger('montant_paiement');
            $table->enum('mode_paiement', ['MTN momo', 'Orange Money', 'especes', 'simuler']);
            $table->string('telephone_debiter', 30)->nullable();
            $table->string('reference_interne')->unique();
            $table->string('reference_prestataire')->nullable();
            $table->enum('statut_paiement', ['en attente', 'reussi', 'echouer', 'annuler', 'expirer'])->default('en attente');
            $table->dateTime('date_paiement')->nullable();
            $table->text('motif_echec');
            $table->string('numero_de_recu', 30)->nullable()->unique();
            $table->string('recu_pdf')->nullable();
            $table->unsignedInteger('id_facture');
            $table->unsignedInteger('id_utilisateur');
            $table->foreign('id_facture')->references('id_facture')->on('factures')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
