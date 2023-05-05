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
        Schema::create('actividades', function (Blueprint $table) {
            $table->id('idActividad');
            $table->unsignedBigInteger('CompendioPK')->nullable();
            $table->string('nombre', 50);
            $table->string('descripcion', 255);
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->timestamps();

            $table->foreign('CompendioPK')->references('idCompendio')->on('compendios')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('actividades');
    }
};
