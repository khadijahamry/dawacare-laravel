<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class MedicationSchedule extends Model
{
    protected $fillable = [
        'medication_id',
        'reminder_time',
        'start_date',
        'end_date',
        'days_of_week',
        'dose_instruction',
    ];

    protected $casts = [
        'days_of_week' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class);
    }
    public function intakes(): HasMany
{
    return $this->hasMany(MedicationIntake::class, 'medication_schedule_id');
}
}