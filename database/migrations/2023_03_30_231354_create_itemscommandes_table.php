<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
    Item_commandes : id_item, grandeur, quantite, #id_produit, #nom_couleur
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('itemscommandes', function (Blueprint $table) {
            $table->id();
            $table->string('taille', 20);
            $table->string('produit', 20);
            $table->integer('quantite');
            $table->string('couleur', 20);
            $table->foreignId('campagne_id')->constrained();
            $table->foreignId('user_id')->constrained();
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
        Schema::dropIfExists('itemscommandes');
    }
};
