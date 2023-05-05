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
        Schema::create('citas', function (Blueprint $table) {
            $table->id('idCita');
            $table->unsignedBigInteger('idSolicitudUsrRol');
            $table->foreign('idSolicitudUsrRol')->references('idSoliUsrRol')->on('solicitud_usuario_rol_tecnico');
            $table->date('fecha_cita');
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();
            $table->enum('estado', ['Sin completar', 'En proceso', 'Completada'])->default('En proceso');
            $table->unsignedBigInteger('idCitaAnterior')->nullable();
            $table->text('Observaciones')->nullable();
            $table->timestamps();
            $table->foreign('idCitaAnterior')->references('idCita')->on('citas');
        });
    }

    public function down()
    {
        Schema::dropIfExists('citas');
    }
};
