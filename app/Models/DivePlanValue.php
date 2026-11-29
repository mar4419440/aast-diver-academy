<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DivePlanValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'dive_plan_id',
        'field_key',
        'value',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(DivePlan::class, 'dive_plan_id');
    }
}
