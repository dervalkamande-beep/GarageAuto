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
        Schema::create('notifications_apps', function (Blueprint $table) {
            $table->increments("id_notification");
            $table->enum("type_notification", ["rendez vous", "reparation", "devis", "facture", "rappel entretien", "document expire", "alerte stock"]);
            $table->string("titre_notif", 180);
            $table->text("message");
            $table->json("donnees")->nullable();
            $table->timestamp("date_lecture")->nullable();
            $table->string("cle_unique")->nullable()->unique();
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
        Schema::dropIfExists('notifications_apps');
    }
};
