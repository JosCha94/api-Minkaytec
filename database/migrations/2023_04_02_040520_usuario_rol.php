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
        Schema::create('usuario_rol', function (Blueprint $table) {
            $table->id('idUsuarioRol');
            $table->unsignedBigInteger('idUsuario');
            $table->unsignedBigInteger('idRol');
            $table->boolean('estado')->default(true);
            $table->timestamps();

            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('no action')->onUpdate('no action');
            $table->foreign('idRol')->references('idRol')->on('roles')->onDelete('no action')->onUpdate('no action');

            $table->unique(['idUsuario', 'idRol']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuario_rol');
    }
};
