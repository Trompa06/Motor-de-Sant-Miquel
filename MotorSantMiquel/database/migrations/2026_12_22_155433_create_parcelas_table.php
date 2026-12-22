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
        Schema::create('parcelas', function (Blueprint $table) {
            $table->id();
            $table->string('ref_catastral')->unique();
            $table->enum('fase', ['planton', 'adulto']);
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('caseta_id')->constrained()->onDelete('restrict');
            $table->foreignId('cultivo_id')->constrained()->onDelete('restrict');
            $table->foreignId('plan_id')->nullable()->constrained('planes_hidrologicos')->onDelete('restrict');
            $table->integer('riegos_manual_sem')->nullable();
            $table->integer('dosis_pct')->default(100);
            $table->boolean('pausada')->default(false);
            $table->boolean('pausada_regaor')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcelas');
    }
};
