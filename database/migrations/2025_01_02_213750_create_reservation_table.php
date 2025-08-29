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
        Schema::create('reservation', function (Blueprint $table) {
            $table->id();
            $table->integer("la_duree_du_sejour");
            $table->date("date_de_reservation");
            $table->date("date_de_checkout");
            $table->unsignedBigInteger("id_client");
            $table->unsignedBigInteger("id_chambre");
            $table->foreign("id_client")->references("id")->on("client");
            $table->foreign("id_chambre")->references("id")->on("chambre");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation');
    }
};
