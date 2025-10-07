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
        Schema::create('divulgacions', function (Blueprint $table) {
            $table->id();
            $table->string('tipoinfo_cult');
            $table->string('titulo_cult');
            $table->string('descripcion_cult');
            $table->string('archivo_cult')->nullable();
            $table->string('hrs_cult');
            $table->string('fecha_cult');
            $table->string('imagen_d');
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
        Schema::dropIfExists('divulgacions');
    }
};
