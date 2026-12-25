<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingShipSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'maritime_course_id',
        'ship_name',
        'departure_port',
        'start_date',
        'end_date',
        'capacity',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'capacity' => 'integer',
        ];
    }

    public function maritimeCourse(): BelongsTo
    {
        return $this->belongsTo(MaritimeCourse::class);
    }
}
