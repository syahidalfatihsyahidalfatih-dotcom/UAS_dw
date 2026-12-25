<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaritimeCourse extends Model
{
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'summary',
        'description',
        'duration_days',
        'requirements',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function trainingShipSchedules(): HasMany
    {
        return $this->hasMany(TrainingShipSchedule::class);
    }

    protected function slugSourceColumn(): string
    {
        return 'name';
    }
}
