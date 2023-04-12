<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campagne_produit', function (Blueprint $table) {
            $table->integer('nb_max');
            $table->foreignId('couleur_id')->constrained();
            $table->foreignId('produit_id')->constrained();
            $table->foreignId('campagne_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('campagne_produit');
    }
};
