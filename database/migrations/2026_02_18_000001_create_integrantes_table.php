<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('integrantes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('area_id')
                ->constrained('areas')
                ->cascadeOnDelete();

            $table->string('nombre');

            $table->timestamps();

            $table->unique(['area_id', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integrantes');
    }
};
