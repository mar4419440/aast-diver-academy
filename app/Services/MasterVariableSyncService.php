<?php

namespace App\Services;

use App\Models\FieldOption;
use App\Models\FormTemplateField;
use App\Models\MasterVariable;
use App\Models\MasterVariableOption;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MasterVariableSyncService
{
    /**
     * Synchronize a master variable's options to all matching form template fields across all templates.
     */
    public static function syncVariableToTemplateFields(MasterVariable $masterVariable): void
    {
        $fields = FormTemplateField::where('field_key', $masterVariable->variable_key)->get();
        $activeOptions = $masterVariable->activeOptions()->get();

        foreach ($fields as $field) {
            // If field is text and now has master variable options, upgrade to select
            if ($field->type === 'text' && $activeOptions->isNotEmpty()) {
                $field->update(['type' => 'select']);
            }

            // Sync options to field_options table
            DB::transaction(function () use ($field, $activeOptions) {
                // Delete existing field options
                $field->options()->delete();

                // Re-insert from master variable
                foreach ($activeOptions as $opt) {
                    $field->options()->create([
                        'value' => $opt->value,
                        'label_ar' => $opt->label_ar ?: $opt->value,
                        'label_en' => $opt->label_en ?: ($opt->label_ar ?: $opt->value),
                    ]);
                }
            });
        }
    }

    /**
     * Get active options for a field key, prioritizing MasterVariable options.
     */
    public static function getOptionsForFieldKey(string $fieldKey): Collection
    {
        $master = MasterVariable::where('variable_key', $fieldKey)->where('is_active', true)->first();
        if ($master && $master->activeOptions()->exists()) {
            return $master->activeOptions->map(fn ($opt) => (object) [
                'value' => $opt->value,
                'label_ar' => $opt->label_ar ?: $opt->value,
                'label_en' => $opt->label_en ?: ($opt->label_ar ?: $opt->value),
            ]);
        }

        // Fallback to field_options on any field matching this key
        $field = FormTemplateField::where('field_key', $fieldKey)->has('options')->first();
        if ($field) {
            return $field->options->map(fn ($opt) => (object) [
                'value' => $opt->value,
                'label_ar' => $opt->label_ar,
                'label_en' => $opt->label_en,
            ]);
        }

        return collect();
    }

    /**
     * Seed master variables and their options from existing database field options and catalogue.
     */
    public static function seedFromExistingFields(): int
    {
        $fields = FormTemplateField::with('options')->get();
        $importedCount = 0;

        foreach ($fields as $field) {
            if ($field->options->isEmpty()) {
                continue;
            }

            $master = MasterVariable::firstOrCreate(
                ['variable_key' => $field->field_key],
                [
                    'name_ar' => $field->label_ar,
                    'name_en' => $field->label_en,
                    'section' => $field->section,
                    'is_active' => true,
                ]
            );

            $sortOrder = 1;
            foreach ($field->options as $opt) {
                $exists = $master->options()->where('value', $opt->value)->exists();
                if (! $exists) {
                    $master->options()->create([
                        'value' => $opt->value,
                        'label_ar' => $opt->label_ar ?: $opt->value,
                        'label_en' => $opt->label_en ?: ($opt->label_ar ?: $opt->value),
                        'sort_order' => $sortOrder++,
                        'is_active' => true,
                    ]);
                    $importedCount++;
                }
            }
        }

        return $importedCount;
    }
}
