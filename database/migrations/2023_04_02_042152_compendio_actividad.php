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
        Schema::create('compendios_actividades', function (Blueprint $table) {
            $table->id('idCompendioActividade');
            $table->unsignedBigInteger('idActividad');
            $table->unsignedBigInteger('idImagen');
            $table->unsignedBigInteger('idCita');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->longText('detalle_compendio')->nullable();
            $table->timestamps();

            $table->foreign('idActividad')->references('idActividad')->on('actividades')->onDelete('no action')->onUpdate('no action');
            $table->foreign('idImagen')->references('idImagen')->on('imagenes')->onDelete('no action')->onUpdate('no action');
            $table->foreign('idCita')->references('idCita')->on('citas')->onDelete('no action')->onUpdate('no action');
        });
    }

    public function down()
    {
        Schema::dropIfExists('compendios_actividades');
    }
};
