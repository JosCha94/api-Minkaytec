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
        Schema::create('comprobantes_pagos', function (Blueprint $table) {
            $table->id('idComprobantePago');
            $table->unsignedBigInteger('idCita');
            $table->enum('tipo_comprobante', ['Boleta', 'Factura', 'Recibo Honorario']);
            $table->string('serie_comprobante', 6);
            $table->integer('nro_comprobante');
            $table->string('descripcion', 255);
            $table->decimal('igv');
            $table->decimal('monto_total');
            $table->string('razon_social', 255);
            $table->boolean('estado')->nullable()->default(true);
            $table->timestamps();

            $table->foreign('idCita')->references('idCita')->on('citas')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('comprobantes_pagos');
    }
};
