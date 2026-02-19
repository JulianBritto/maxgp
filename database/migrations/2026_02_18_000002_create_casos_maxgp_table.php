<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('casos_maxgp', function (Blueprint $table) {
            $table->id();

            $table->string('nro_caso')->unique();
            $table->string('cliente');
            $table->string('contacto')->nullable();
            $table->string('tipo')->nullable();
            $table->text('asunto')->nullable();
            $table->string('estado')->index();

            $table->dateTime('fecha_apertura')->index();
            $table->dateTime('fecha_cierre')->nullable()->index();

            $table->foreignId('creador_integrante_id')
                ->nullable()
                ->constrained('integrantes')
                ->nullOnDelete();

            $table->foreignId('asignado_integrante_id')
                ->nullable()
                ->constrained('integrantes')
                ->nullOnDelete();

            $table->string('actividad_actual')->nullable();
            $table->string('criticidad')->nullable()->index();
            $table->dateTime('fecha_ult_actividad')->nullable()->index();

            $table->timestamps();

            $table->index(['creador_integrante_id', 'asignado_integrante_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('casos_maxgp');
    }
};
