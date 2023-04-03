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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('idUsuario');
            $table->string('nombres', 255);
            $table->string('apellidos', 255);
            $table->enum('tipo_documento', ['DNI', 'RUC', 'CARNET_EXTRANJERIA']);
            $table->string('numero_documento', 12)->unique();
            $table->string('telefono', 9);
            $table->string('correo', 50)->unique();
            $table->string('password', 255);
            $table->rememberToken();
            $table->boolean('estado')->default(1);
            $table->boolean('ocupado')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuarios');
    }
};
