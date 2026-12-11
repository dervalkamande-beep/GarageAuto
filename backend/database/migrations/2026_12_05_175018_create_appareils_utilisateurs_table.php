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
        Schema::create('appareils_utilisateurs', function (Blueprint $table) {
            $table->increments("id_appareil");
            $table->string("jeton_push")->unique();
            $table->enum("plateforme", ['android', 'ios']);
            $table->timestamp("derniere_activite");
            $table->unsignedInteger("id_utilisateur");
            $table->foreign("id_utilisateur")->references("id_utilisateur")->on("utilisateurs")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appareils_utilisateurs');
    }
};
