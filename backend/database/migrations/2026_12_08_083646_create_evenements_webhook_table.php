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
        Schema::create('evenements_webhook', function (Blueprint $table) {
            $table->increments('id_webhook');
            $table->enum('prestataire', ['campay', 'notchpay', 'cinetpay']);
            $table->string('identifiant', 30);
            $table->string('reference_transaction', 40)->nullable();
            $table->json('contenu_recu');
            $table->boolean('traiter')->default('false');
            $table->dateTime('date_traitement')->nullable();
            $table->string('erreur')->nullable();
            $table->datetime('date_reception');
            $table->boolean('signature_valide');
            $table->unsignedInteger('id_paiement')->nullable();
            $table->foreign('id_paiement')->references('id_paiement')->on('paiements')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evenements_webhook');
    }
};
