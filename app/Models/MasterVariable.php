<?php

namespace App\Models;

use App\Services\MasterVariableSyncService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterVariable extends Model
{
    use HasFactory;

    protected $fillable = [
        'variable_key',
        'name_ar',
        'name_en',
        'section',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function (MasterVariable $variable) {
            MasterVariableSyncService::syncVariableToTemplateFields($variable);
        });
    }

    public function options(): HasMany
    {
        return $this->hasMany(MasterVariableOption::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activeOptions(): HasMany
    {
        return $this->options()->where('is_active', true);
    }

    public function templateFields(): HasMany
    {
        return $this->hasMany(FormTemplateField::class, 'field_key', 'variable_key');
    }
}
