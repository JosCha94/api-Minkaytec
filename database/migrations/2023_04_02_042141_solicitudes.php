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
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id('idSolicitud');
            $table->unsignedBigInteger('ClientePK');
            $table->foreign('ClientePK')->references('idUsuarioRol')->on('usuario_rol');
            $table->string('servicio', 255);
            $table->enum('equipo', ['Computadora', 'LapTop', 'Tablet', 'SmartPhone']);
            $table->enum('modo_atencion', ['Remoto', 'A domicilio']);
            $table->text('detalle_problema');
            $table->string('direccion', 100)->nullable();
            $table->date('fecha');
            $table->time('hora');
            $table->enum('estado', ['Aceptada', 'Sin aceptar'])->default('Sin aceptar');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('solicitudes');
    }
};
