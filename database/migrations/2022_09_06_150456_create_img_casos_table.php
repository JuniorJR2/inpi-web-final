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
        Schema::create('def_seguimientos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombreClien');
            $table->string('apellidoP_Clien');
            $table->string('apellidoM_Clien');
            $table->string('telefono_Clien');
            $table->string('correo_Clien');
            $table->string('direccion_Clien');
            $table->string('descripcion');
            $table->string('estatus');
            $table->string('archivo_caso');
            $table->timestamps();
        });
        Schema::create('div_contenidos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('modulo_cont');
            $table->string('tipo_cont');
            $table->string('titulo_cont');
            $table->string('descripcion_cont');
            $table->string('img_cont')->nullable();
            $table->string('vid_cont')->nullable();
            $table->string('doc_cont')->nullable();
            $table->string('fecha_cont')->nullable();
            $table->string('hora_cont')->nullable();
            $table->string('fecha_inicio')->nullable();
            $table->string('fecha_fin')->nullable();
            $table->timestamps();
        });

        Schema::create('img_casos', function (Blueprint $table) {
            $table->id();
            $table->integer('caso_id')->nullable()->unsigned();
            $table->foreign('caso_id')->references('id')->on('def_seguimientos')->onDelete('cascade');
            $table->integer('proyecto_id')->nullable()->unsigned();
            $table->foreign('proyecto_id')->references('id')->on('div_contenidos')->onDelete('cascade');
            $table->string('imagen');
            $table->string('path');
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
        Schema::dropIfExists('def_seguimientos');
        Schema::dropIfExists('div_contenidos');
        Schema::dropIfExists('img_casos');
    }
};
