<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egresado_encuesta_envios', function (Blueprint $table) {
            $table->id();
            $table->string('survey_id', 100);
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at');
            $table->timestamps();

            $table->unique(['survey_id', 'user_id']);
            $table->index(['survey_id', 'submitted_at']);
        });

        Schema::create('egresado_encuesta_respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')
                ->constrained('egresado_encuesta_envios')
                ->cascadeOnDelete();
            $table->string('question_id', 100);
            $table->text('question_text');
            $table->string('question_type', 40);
            $table->json('answer');
            $table->timestamps();

            $table->unique(['submission_id', 'question_id']);
            $table->index(['question_id', 'question_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egresado_encuesta_respuestas');
        Schema::dropIfExists('egresado_encuesta_envios');
    }
};
