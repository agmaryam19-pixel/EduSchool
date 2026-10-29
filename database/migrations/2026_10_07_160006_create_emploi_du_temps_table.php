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
        Schema::create('emploi_du_temps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('classe_id');
            $table->unsignedBigInteger('matiere_id');
            $table->unsignedBigInteger('professeur_id');
            $table->string('jour');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->string('salle');
            $table->string('annee_scolaire');
            $table->timestamps();

            $table->foreign('classe_id')
                ->references('id')
                ->on('classes')
                ->cascadeOnDelete();

            $table->foreign('matiere_id')
                ->references('id')
                ->on('matieres')
                ->cascadeOnDelete();

            $table->foreign('professeur_id')
                ->references('id')
                ->on('professeurs')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emploi_du_temps');
    }
};
