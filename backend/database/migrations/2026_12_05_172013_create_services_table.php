<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Pest\Support\Description;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->increments('id_service');
            $table->string('nom_service', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->unsignedInteger('prix_indicatif');
            $table->unsignedInteger('duree_estimee_min');
            $table->boolean('actif')->default('true');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
