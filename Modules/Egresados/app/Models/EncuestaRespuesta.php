<?php

namespace Modules\Egresados\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EncuestaRespuesta extends Model
{
    protected $table = 'egresado_encuesta_respuestas';

    protected $fillable = [
        'submission_id',
        'question_id',
        'question_text',
        'question_type',
        'answer',
    ];

    protected function casts(): array
    {
        return [
            'answer' => 'json',
        ];
    }

    public function envio(): BelongsTo
    {
        return $this->belongsTo(EncuestaEnvio::class, 'submission_id');
    }
}
