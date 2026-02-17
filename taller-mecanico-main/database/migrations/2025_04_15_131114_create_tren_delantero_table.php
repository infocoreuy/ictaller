<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::create('tren_delantero', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarea_id')->constrained('tareas')->onDelete('cascade');
            $table->string('conv')->nullable()->default(false);
            $table->string('comba')->nullable()->default(false);
            $table->string('avance')->nullable()->default(false);
            $table->string('rotulas')->nullable()->default(false);
            $table->string('punteros')->nullable()->default(false);
            $table->string('bujes')->nullable()->default(false);
            $table->string('caja_direccion')->nullable()->default(false);
            $table->string('conv2')->nullable()->default(false);
            $table->string('comba2')->nullable()->default(false);
            $table->string('avance2')->nullable()->default(false);
            $table->string('amort')->nullable()->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tren_delantero');
    }
};
