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
        Schema::create('solicitud_usuario_rol_tecnico', function (Blueprint $table) {
            $table->id('idSoliUsrRol');
            $table->unsignedBigInteger('idSolicitud');
            $table->unsignedBigInteger('TecnicoPK');
            $table->enum('estado', ['Aceptada', 'Reprogramada', 'Rechazada', 'Sin aceptar'])->default('Sin aceptar');
            $table->string('observaciones', 100)->nullable();
            $table->timestamps();

            $table->foreign('idSolicitud')
                ->references('idSolicitud')
                ->on('solicitudes')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('TecnicoPK')
                ->references('idUsuarioRol')
                ->on('usuario_rol')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->unique(['idSolicitud', 'TecnicoPK']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('Solicitud_Usuario_Rol');
    }
};
