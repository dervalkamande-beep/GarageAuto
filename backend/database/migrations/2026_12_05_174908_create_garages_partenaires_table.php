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
        Schema::create('garages_partenaires', function (Blueprint $table) {
            $table->increments('id_partenaire');
            $table->string('nom_garage');
            $table->enum('type_garage', ['garage', 'depanneur']);
            $table->string('telephone');
            $table->string('adresse')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('horaire_ouverture');
            $table->enum('statut', ['actif', 'inactif']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garages_partenaires');
    }
};
