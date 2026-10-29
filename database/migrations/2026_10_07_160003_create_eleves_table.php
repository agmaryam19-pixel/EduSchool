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
        Schema::create('eleves', function (Blueprint $table) {
            $table->id();
            $table->string('prenom');
            $table->string('nom');
            $table->date('date_naissance');
            $table->string('lieu_naissance')->nullable();
            $table->string('genre');
            $table->string('nationalite')->nullable();
            $table->string('photo')->nullable();
            $table->string('identifiant')->unique();
            $table->unsignedBigInteger('classe_id')->nullable();
            $table->string('annee_scolaire');
            $table->date('date_inscription');
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('nom_responsable')->nullable();
            $table->string('lien_parente')->nullable();
            $table->string('telephone_responsable')->nullable();
            $table->string('statut');
            $table->timestamps();

            $table->foreign('classe_id')
                ->references('id')
                ->on('classes')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('eleves');
    }
};
