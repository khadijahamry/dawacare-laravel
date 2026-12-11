<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 use Illuminate\Database\Eloquent\Relations\HasMany;
class Medication extends Model
{
   
    protected $fillable = [
        'user_id',
        'name',
        'dosage',
        'form',
        'stock_quantity',
        'stock_alert_threshold',
        'notes'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function schedules(): HasMany
{
    return $this->hasMany(MedicationSchedule::class);
}
public function intakes(): HasMany
{
    return $this->hasMany(MedicationIntake::class);
}
public function familyMember()
{
    return $this->belongsTo(FamilyMember::class);
}
}