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
        Schema::create('repuesto_entrada', function (Blueprint $table) {
            $table->id('idRepuestoEntrada');
            $table->unsignedBigInteger('idRepuesto');
            $table->unsignedBigInteger('idEntrada');
            $table->decimal('precio', 16, 2);
            $table->bigInteger('cantidad');
            $table->decimal('subtotal', 16, 2);
            $table->timestamps();

            $table->unique(['idRepuesto', 'idEntrada']);

            $table->foreign('idRepuesto')->references('idRepuesto')->on('repuestos')
                ->onDelete('no action')->onUpdate('no action');

            $table->foreign('idEntrada')->references('idEntrada')->on('entradas')
                ->onDelete('no action')->onUpdate('no action');
        });
    }

    public function down()
    {
        Schema::dropIfExists('repuestos_entradas');
    }
};
