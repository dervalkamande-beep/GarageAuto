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
        Schema::create('factures', function (Blueprint $table) {
            $table->increments('id_facture');
            $table->string('numero_facture', 30);
            $table->enum('statut', ['brouillon', 'publiee', 'partiellement payee', 'payee', 'annulee'])->default('brouillon');
            $table->unsignedInteger('total_ht');
            $table->unsignedInteger('montant_tva');
            $table->unsignedInteger('total_ttc');
            $table->decimal('taux_tva', 5, 2);
            $table->unsignedInteger('montant_paye')->default('0');
            $table->dateTime('date_publication')->nullable();
            $table->text('motif_annulation')->nullable();
            $table->string('pdf_facture')->nullable();
            $table->unsignedInteger('id_reparation')->unique();
            $table->unsignedInteger('id_version_devis')->unique();
            $table->unsignedInteger('publier_par')->nullable();
            $table->foreign('id_reparation')->references('id_reparation')->on('reparations')->onDelete('restrict');
            $table->foreign('id_version_devis')->references('id_version_devis')->on('versions_devis')->onDelete('restrict');
            $table->foreign('publier_par')->references('id_utilisateur')->on('utilisateurs')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
