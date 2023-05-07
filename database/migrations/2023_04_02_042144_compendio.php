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
        Schema::create('compendios', function (Blueprint $table) {
            $table->id('idCompendio');
            $table->unsignedBigInteger('idCita')->unique();
            $table->longText('detalle_compendio')->nullable();
            $table->timestamps();

            $table->foreign('idCita')->references('idCita')->on('citas')->onDelete('no action')->onUpdate('no action');
        });
    }

    public function down()
    {
        Schema::dropIfExists('compendios_actividades');
    }
};
