<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('casos', function (Blueprint $table) {
            $table->id();

            $table->string('nro_caso')->unique();
            $table->string('cliente');
            $table->string('contacto')->nullable();
            $table->string('tipo')->nullable();
            $table->text('asunto')->nullable();
            $table->string('estado')->index();

            $table->dateTime('fecha_apertura')->index();
            $table->dateTime('fecha_cierre')->nullable()->index();

            $table->string('creador')->nullable();
            $table->string('asignado_a')->nullable();
            $table->string('actividad_actual')->nullable();
            $table->string('criticidad')->nullable()->index();
            $table->dateTime('fecha_ult_actividad')->nullable()->index();

            $table->foreignId('area_id')->nullable()->constrained('areas');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('casos');
    }
};
