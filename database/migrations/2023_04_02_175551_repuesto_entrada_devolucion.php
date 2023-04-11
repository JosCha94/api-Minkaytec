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
            $table->unsignedBigInteger('idRepuEntrada');
            $table->unsignedBigInteger('idDevolucion');
            $table->timestamps();

            $table->unique(['idRepuEntrada', 'idDevolucion']);

            $table->foreign(['idRepuEntrada'])->references(['idRepuestoEntrada'])->on('repuesto_entrada')
                ->onDelete('no action')->onUpdate('no action');

            $table->foreign('idDevolucion')->references('idDevolucion')->on('devoluciones')
                ->onDelete('no action')->onUpdate('no action');
        });
    }

    public function down()
    {
        Schema::dropIfExists('repuesto_entrada_devolucion');
    }
};
