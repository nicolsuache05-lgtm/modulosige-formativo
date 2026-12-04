<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEgresadoSeguimientosTable extends Migration
{
    public function up(): void
    {
        Schema::create('egresado_seguimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apprentice_id')->constrained('apprentices')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('contact_channel', 100);
            $table->date('contacted_at');
            $table->string('employment_status', 100)->nullable();
            $table->string('company_or_occupation')->nullable();
            $table->text('observations');
            $table->timestamps();

            $table->index(['apprentice_id', 'contacted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egresado_seguimientos');
    }
}
