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
        Schema::create('usuario_rol_especialidad', function (Blueprint $table) {
            $table->unsignedBigInteger('UsuarioRolPk');
            $table->unsignedBigInteger('idEspecialidad');
            $table->boolean('estado')->default(1);
            $table->timestamps();

            $table->foreign('idEspecialidad')->references('idEspecialidad')->on('especialidades')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('UsuarioRolPk')->references('idUsuarioRol')->on('usuario_rol')->onDelete('cascade')->onUpdate('cascade');

            $table->primary(['UsuarioRolPk', 'idEspecialidad']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuario_rol_especialidad');
    }
};
