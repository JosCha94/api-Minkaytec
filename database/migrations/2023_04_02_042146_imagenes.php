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
        Schema::create('imagenes', function (Blueprint $table) {
            $table->id('idImagen');
            $table->string('imagen_url', 500);
            $table->string('thumbnail_url', 500);
            $table->unsignedBigInteger('ActividadPK')->nullable();
            $table->timestamps();

            $table->foreign('ActividadPK')->references('idActividad')->on('actividades')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('imagenes');
    }
};
