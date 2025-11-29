<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id(); 
            $table->string('cc');
            $table->decimal('pago_mensual', 10, 2);
            $table->date('fecha_de_pago');
            $table->string('direccion_ip_del_cliente');
            $table->timestamps();

            $table->foreign('cc')->references('cc')->on('clientes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
