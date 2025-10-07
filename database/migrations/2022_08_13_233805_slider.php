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
        Schema::create('slider', function (Blueprint $table) {
            $table->increments('id');
            $table->string('modulo_sld');
            $table->string('img_sld');
            $table->string('doc_sld');
            $table->string('vid_sld');
            $table->string('texto_sld');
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
        Schema::dropIfExists('slider');
    }
};
