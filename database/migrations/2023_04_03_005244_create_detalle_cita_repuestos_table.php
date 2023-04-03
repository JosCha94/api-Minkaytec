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
        Schema::create('detalle_cita_repuesto', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idRepuesto');
            $table->unsignedBigInteger('idCita');
            $table->decimal('precio_real', 8, 2);
            $table->bigInteger('cantidad');
            $table->decimal('subtotal', 8, 2);
            $table->timestamps();

            $table->foreign('idRepuesto')->references('idRepuesto')->on('repuestos')->onDelete('cascade');
            $table->foreign('idCita')->references('idCita')->on('citas')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('detalle_cita_repuesto');
    }
};
