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
        Schema::create('planes_hidrologicos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('cultivo_id')->constrained()->onDelete('restrict');
            $table->foreignId('caseta_id')->nullable()->constrained()->onDelete('restrict');
            $table->enum('fase', ['planton', 'adulto']);
            $table->integer('riegos_completos_sem');
            $table->integer('medios_riegos_sem');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planes_hidrologicos');
    }
};
