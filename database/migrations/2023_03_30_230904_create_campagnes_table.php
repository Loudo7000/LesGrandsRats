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
        Schema::create('campagnes', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 200)->default('Campagne');
            $table->integer('nbmax')->default(1);
            $table->date('dateDebutSondage')->nullable();
            $table->date('dateFinSondage')->nullable();
            $table->date('dateFinCampagne')->nullable();
            $table->string('etat', 20)->default('Privé');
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
        Schema::dropIfExists('campagnes');
    }
};
