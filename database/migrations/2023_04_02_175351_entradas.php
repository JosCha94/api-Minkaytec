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
        Schema::create('entradas', function (Blueprint $table) {
            $table->id('idEntrada');
            $table->unsignedBigInteger('idProveedor');
            $table->bigInteger('cantidad');
            $table->decimal('monto', 16, 2);
            $table->string('serie_factura', 5)->unique();
            $table->string('nro_factura', 20)->unique();
            $table->dateTime('fecha_registro');
            $table->dateTime('fecha_factura');
            $table->timestamps();
            $table->foreign('idProveedor')->references('idProveedor')->on('proveedores');
        });
    }

    public function down()
    {
        Schema::dropIfExists('entradas');
    }
};
