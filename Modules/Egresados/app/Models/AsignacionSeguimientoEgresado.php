<?php

namespace Modules\Egresados\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\SICA\Entities\Course;

class AsignacionSeguimientoEgresado extends Model
{
    protected $table = 'egresado_seguimiento_asignaciones';

    protected $fillable = [
        'instructor_id',
        'course_id',
        'assigned_by',
        'follow_up_type',
        'observations',
        'status',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
