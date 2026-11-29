<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FieldOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_template_field_id',
        'label_ar',
        'label_en',
        'value',
    ];

    public function field(): BelongsTo
    {
        return $this->belongsTo(FormTemplateField::class, 'form_template_field_id');
    }
}
