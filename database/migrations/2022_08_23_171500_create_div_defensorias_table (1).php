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
        Schema::create('div_defensorias', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_info');
            $table->string('titulo_info');
            $table->string('descripcion_info');
            $table->string('hora_info');
            $table->string('fecha_info');
            $table->string('ubicacion_info');
            $table->string('archivo_info')->nullable();
            $table->string('imagen_info');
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
        Schema::dropIfExists('div_defensorias');
    }
};
