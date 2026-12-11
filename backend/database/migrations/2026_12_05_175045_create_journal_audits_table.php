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
        Schema::create('journal_audits', function (Blueprint $table) {
            $table->increments("id_journal");
            $table->string("action", 130);
            $table->string("type_entite", 130);
            $table->unsignedInteger("id_entite")->nullable();
            $table->json("nouvelle_valeur")->nullable();
            $table->json("ancienne_valeur")->nullable();
            $table->unsignedInteger("id_utilisateur")->nullable();
            $table->foreign("id_utilisateur")->references("id_utilisateur")->on("utilisateurs")->onDelete("set null");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_audits');
    }
};
