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
        Schema::create('daily_logs', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key: Relaciona este registro con un usuario
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Fecha del registro (ej: 2026-07-04)
            $table->date('log_date');
            
            // Número de cigarrillos (0 = éxito, >0 = recaída)
            $table->integer('cigarettes_smoked')->default(0);
            
            // Estado de ánimo (del 1 al 5)
            $table->tinyInteger('mood')->nullable();
            
            // Notas adicionales
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Evitar que un usuario tenga dos registros el mismo día
            $table->unique(['user_id', 'log_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_logs');
    }
};
