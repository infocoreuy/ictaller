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
        Schema::create('tren_trasero', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarea_id')->constrained('tareas')->onDelete('cascade');
            $table->string('conv')->nullable()->default(false);
            $table->string('comba')->nullable()->default(false);
            $table->string('brazos_susp')->nullable()->default(false);
            $table->string('articulaciones')->nullable()->default(false);
            $table->string('conv2')->nullable()->default(false);
            $table->string('comba2')->nullable()->default(false);
            $table->string('amort')->nullable()->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tren_trasero');
    }
};
