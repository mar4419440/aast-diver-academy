<?php

namespace App\Models;

use App\Models\Scopes\InstructorDivePlanScope;
use App\Observers\DivePlanObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ScopedBy([InstructorDivePlanScope::class])]
#[ObservedBy([DivePlanObserver::class])]
class DivePlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sku',
        'instructor_id',
        'form_template_id',
        'diver_name',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function formTemplate(): BelongsTo
    {
        return $this->belongsTo(FormTemplate::class, 'form_template_id');
    }

    public function values(): HasMany
    {
        return $this->hasMany(DivePlanValue::class, 'dive_plan_id');
    }

    /**
     * Helper to get values as key-value associative array
     */
    public function getValuesMapAttribute(): array
    {
        return $this->values->pluck('value', 'field_key')->toArray();
    }
}
