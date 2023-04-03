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
        Schema::create('repuestos', function (Blueprint $table) {
            $table->id('idRepuesto');
            $table->string('numero_serie', 45)->unique();
            $table->string('modelo', 250);
            $table->string('nombre', 250);
            $table->decimal('precio');
            $table->bigInteger('stock')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('repuestos');
    }
};
