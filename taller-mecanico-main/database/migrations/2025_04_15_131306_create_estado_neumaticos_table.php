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
        Schema::create('estado_neumaticos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarea_id')->constrained('tareas')->onDelete('cascade');
            $table->string('delanteros_derechos')->nullable()->default(false);
            $table->string('delanteros_izquierdos')->nullable()->default(false);  
            $table->string('traseros_derechos')->nullable()->default(false);  
            $table->string('traseros_izquierdos')->nullable()->default(false);  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estado_neumaticos');
    }
};
