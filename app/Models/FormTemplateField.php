<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormTemplateField extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_template_id',
        'field_key',
        'label_ar',
        'label_en',
        'type',
        'x',
        'y',
        'width',
        'height',
        'page',
        'section',
        'is_diver_name',
        'sort_order',
    ];

    protected $casts = [
        'x' => 'float',
        'y' => 'float',
        'width' => 'float',
        'height' => 'float',
        'page' => 'integer',
        'is_diver_name' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function formTemplate(): BelongsTo
    {
        return $this->belongsTo(FormTemplate::class, 'form_template_id');
    }

    public function template(): BelongsTo
    {
        return $this->formTemplate();
    }

    public function options(): HasMany
    {
        return $this->hasMany(FieldOption::class, 'form_template_field_id');
    }
}
