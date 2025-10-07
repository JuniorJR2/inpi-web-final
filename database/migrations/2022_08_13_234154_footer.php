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
        //
        schema::create('footer', function (Blueprint $table) {
            $table->increments('id');
            $table->string('direccion_fot');
            $table->string('numero_fot');
            $table->string('correo_fot');
            $table->string('nombre_fot');
            $table->string('img_fot');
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
        //
        schema::dropIfExists('footer');
    }
};
