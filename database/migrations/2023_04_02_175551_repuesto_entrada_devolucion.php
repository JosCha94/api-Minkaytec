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
        Schema::create('repuesto_entrada_devolucion', function (Blueprint $table) {
            $table->unsignedBigInteger('idRepuesto');
            $table->unsignedBigInteger('idEntrada');
            $table->unsignedBigInteger('idDevolucion');
            $table->timestamps();

            $table->primary(['idRepuesto', 'idEntrada', 'idDevolucion']);

            $table->foreign(['idRepuesto', 'idEntrada'])->references(['idRepuesto', 'idEntrada'])->on('repuesto_entrada')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->foreign('idDevolucion')->references('idDevolucion')->on('devoluciones')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('repuesto_entrada_devolucion');
    }
};
