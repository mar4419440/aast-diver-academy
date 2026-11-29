<?php

namespace App\Models;

use App\Services\MasterVariableSyncService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterVariableOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'master_variable_id',
        'value',
        'label_ar',
        'label_en',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(function (MasterVariableOption $option) {
            if ($option->variable) {
                MasterVariableSyncService::syncVariableToTemplateFields($option->variable);
            }
        });

        static::deleted(function (MasterVariableOption $option) {
            if ($option->variable) {
                MasterVariableSyncService::syncVariableToTemplateFields($option->variable);
            }
        });
    }

    public function variable(): BelongsTo
    {
        return $this->belongsTo(MasterVariable::class, 'master_variable_id');
    }
}
