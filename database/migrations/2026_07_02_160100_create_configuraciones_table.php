<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_institucion')->default('Preparatoria del Mariscal');
            $table->string('correo_contacto')->nullable();
            $table->string('logo')->nullable();

            $table->time('hora_entrada')->nullable();
            $table->time('hora_limite')->nullable();
            $table->time('hora_salida')->nullable();

            $table->boolean('qr_mostrar_nombre')->default(true);
            $table->boolean('qr_mostrar_grupo')->default(true);
            $table->boolean('qr_mostrar_foto')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
