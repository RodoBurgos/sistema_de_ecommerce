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
        Schema::create('ajustes', function (Blueprint $table)
        {
            $table->id();

            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('sucursal');
            $table->text('direccion');
            $table->string('email');
            $table->string('telefono');
            $table->text('logo_tipo');
            $table->text('imagen_login');
            $table->string('moneda');
            $table->text('pagina_web')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ajustes');
    }
};
