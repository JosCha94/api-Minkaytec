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
        Schema::create('cita_servicio', function (Blueprint $table) {
            $table->unsignedBigInteger('idCita');
            $table->unsignedBigInteger('idServicio');
            $table->decimal('precio_real', 16, 2)->nullable();
            $table->timestamps();

            $table->foreign('idCita')
                ->references('idCita')
                ->on('citas')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('idServicio')
                ->references('idServicio')
                ->on('servicios')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->primary(['idCita', 'idServicio']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('citas_servicios');
    }
};
