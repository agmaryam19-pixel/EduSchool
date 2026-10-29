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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('eleve_id');
            $table->unsignedBigInteger('matiere_id');
            $table->decimal('note', 5, 2);
            $table->decimal('coefficient', 5, 2);
            $table->string('type_evaluation');
            $table->date('date_evaluation');
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->foreign('eleve_id')
                ->references('id')
                ->on('eleves')
                ->cascadeOnDelete();

            $table->foreign('matiere_id')
                ->references('id')
                ->on('matieres')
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
        Schema::dropIfExists('notes');
    }
};
