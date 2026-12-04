<?php

namespace Modules\Egresados\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\SICA\Entities\Apprentice;

class SeguimientoEgresado extends Model
{
    protected $table = 'egresado_seguimientos';

    protected $fillable = [
        'apprentice_id',
        'user_id',
        'contact_channel',
        'contacted_at',
        'employment_status',
        'company_or_occupation',
        'observations',
    ];

    protected $casts = [
        'contacted_at' => 'date',
    ];

    public function apprentice(): BelongsTo
    {
        return $this->belongsTo(Apprentice::class, 'apprentice_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function getContactChannelLabelAttribute(): string
    {
        $labels = [
            'TELEFONICO' => 'Llamada telefónica',
            'WHATSAPP' => 'Mensaje WhatsApp',
            'CORREO' => 'Correo electrónico',
            'PRESENCIAL' => 'Visita presencial',
        ];

        return $labels[$this->contact_channel] ?? $this->contact_channel;
    }

    public function getEmploymentStatusLabelAttribute(): string
    {
        $labels = [
            'EMPLEADO' => 'Vinculado / Empleado',
            'INDEPENDIENTE' => 'Emprendedor / Propio',
            'EN FORMACION' => 'En etapa productiva',
            'DESEMPLEADO' => 'En búsqueda de empleo',
            'ESTUDIANDO' => 'Continuando estudios',
        ];

        return $labels[$this->employment_status] ?? $this->employment_status ?? 'Sin especificar';
    }

    public function getRegisteredByNameAttribute(): string
    {
        if (!$this->user) {
            return 'Usuario no disponible';
        }

        return $this->user->first_name
            ?? $this->user->name
            ?? $this->user->nickname
            ?? 'Usuario';
    }
}
