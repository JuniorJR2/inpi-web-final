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
        Schema::create('citas_models', function (Blueprint $table) {
            $table->id();
            $table->string('estatus')->nullable();
            $table->string('servicio')->nullable();
            $table->string('title')->nullable();
            $table->string('apellido_p')->nullable();
            $table->string('apellido_m')->nullable();
            $table->string('sexo')->nullable();
            $table->string('promotor')->nullable();
            $table->string('correo')->nullable();
            $table->string('num_telefono')->nullable();
            $table->string('comentarios')->nullable();
            $table->string('tipo_cita')->nullable();
            $table->string('start')->nullable();
            $table->string('end')->nullable();
            $table->string('fecha')->nullable();
            $table->string('hora')->nullable();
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
        Schema::dropIfExists('citas_models');
    }
};
