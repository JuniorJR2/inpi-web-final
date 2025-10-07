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
        Schema::create('div_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('modulo_sld');
            $table->string('titulo_sld');
            $table->string('texto_sld');
            $table->string('img_sld');
            $table->string('doc_sld')->nullable();
            $table->string('vid_sld')->nullable();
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
        Schema::dropIfExists('div_sliders');
    }
};
