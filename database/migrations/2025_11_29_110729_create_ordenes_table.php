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
        Schema::create('ordenes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('usuario_id');
            $table->foreign('usuario_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');

            $table->decimal('total', 10, 2);
            $table->text('direccion_envio');
            $table->enum('metodo_pago', ['TARJETA', 'EFECTIVO', 'QR']);
            $table->string('estado_pago');
            $table->string('estado_orden');

            // Estos campos son si el método de pago es con la tarjeta
            $table->string('ultimos_digitos')->nullable();
            $table->string('tipo_tarjeta')->nullable();
            $table->string('token_pago')->nullable();
            $table->text('nota')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordenes');
    }
};
