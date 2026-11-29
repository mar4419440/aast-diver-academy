<?php

namespace App\Livewire\Instructor;

use App\Models\DivePlan;
use App\Models\DivePlanValue;
use App\Models\FormTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;

class PlanEditor extends Component
{
    public ?DivePlan $plan = null;
    public ?int $planId = null;
    public ?int $templateId = null;
    public ?int $template_id = null;
    public ?FormTemplate $template = null;
    public array $values = [];
    public string $diver_name = '';
    public ?int $instructor_id = null;
    public string $status = 'draft';
    public bool $isEdit = false;
    public string $activeSection = '';

    public function boot(): void
    {
        $resolvedTemplateId = $this->templateId ?: $this->template_id;
        if (! $this->template && $resolvedTemplateId) {
            $this->template = FormTemplate::with('fields.options')->find($resolvedTemplateId);
        }
        if (! $this->plan && $this->planId) {
            $this->plan = DivePlan::withoutGlobalScopes()->find($this->planId);
        }
    }

    public function mount(?int $id = null, ?int $template_id = null): void
    {
        $actualPlanId = null;
        $actualTemplateId = $template_id ?: ($this->template_id ?: request()->query('template_id'));

        if ($id) {
            $possiblePlan = DivePlan::withoutGlobalScopes()->find($id);
            if ($possiblePlan) {
                $actualPlanId = $id;
            } else {
                $actualTemplateId = $id;
            }
        }

        if ($actualPlanId) {
            $plan = DivePlan::withoutGlobalScopes()->findOrFail($actualPlanId);
            Gate::authorize('update', $plan);

            $this->plan = $plan;
            $this->planId = $plan->id;
            $this->templateId = $plan->form_template_id;
            $this->template_id = $plan->form_template_id;
            $this->template = $plan->formTemplate;
            $this->diver_name = $plan->diver_name ?? '';
            $this->instructor_id = $plan->instructor_id;
            $this->status = $plan->status ?? 'draft';
            $this->isEdit = true;

            // Load existing values
            $existing = $plan->values()->pluck('value', 'field_key')->toArray();
            $this->values = $existing;
        } else {
            Gate::authorize('create', DivePlan::class);

            $templateId = $actualTemplateId ?: FormTemplate::where('is_active', true)->orderBy('sort_order')->value('id');
            $this->template = FormTemplate::with('fields.options')->findOrFail($templateId);
            $this->templateId = $this->template->id;
            $this->template_id = $this->template->id;
            $this->isEdit = false;
            $this->instructor_id = Auth::id();

            // Initialize default values
            $fields = $this->template->fields()->with('options')->get();

            foreach ($fields as $field) {
                if ($field->type === 'date' || $field->field_key === 'start_date' || $field->field_key === 'end_date' || str_contains(strtolower($field->field_key), 'date')) {
                    $this->values[$field->field_key] = now()->format('Y-m-d');
                } else {
                    $this->values[$field->field_key] = '';
                }
            }
        }

        // Set default active section
        $firstSection = $this->template->fields->pluck('section')->filter()->first();
        $this->activeSection = $firstSection ?: 'General';
    }

    public function save(string $targetStatus = 'draft'): void
    {
        $this->status = $targetStatus;

        if (! $this->template && ($this->templateId ?: $this->template_id)) {
            $this->template = FormTemplate::with('fields.options')->find($this->templateId ?: $this->template_id);
        }

        if (! $this->plan && $this->planId) {
            $this->plan = DivePlan::withoutGlobalScopes()->find($this->planId);
        }

        // Dynamic validation rules based on template fields
        $rules = [];
        $messages = [];

        $fields = $this->template->fields()->with('options')->get();

        foreach ($fields as $field) {
            $key = 'values.' . $field->field_key;
            $fieldRules = ['nullable'];

            if ($field->type === 'number') {
                $fieldRules[] = 'numeric';
            }

            // CRITICAL REQUIREMENT: Instructors CANNOT free-type controlled fields. Must match field_options!
            if ($field->type === 'select') {
                $allowedValues = $field->options->pluck('value')->toArray();
                if (empty($allowedValues)) {
                    $allowedValues = \App\Services\MasterVariableSyncService::getOptionsForFieldKey($field->field_key)->pluck('value')->toArray();
                }
                if (! empty($allowedValues)) {
                    $fieldRules[] = Rule::in($allowedValues);
                    $messages[$key . '.in'] = __('قيمة الحقل ":field" غير مقبولة. يرجى الاختيار من القائمة المعتمدة فقط.', ['field' => $field->label_ar]);
                }
            }

            $rules[$key] = $fieldRules;
        }

        // Validate diver_name
        $diverNameField = $this->template->fields->firstWhere('is_diver_name', true);
        if ($diverNameField && ! empty($this->values[$diverNameField->field_key])) {
            $this->diver_name = (string) $this->values[$diverNameField->field_key];
        }

        if (empty($this->diver_name) && ! empty($this->values['diver_name'])) {
            $this->diver_name = (string) $this->values['diver_name'];
        }

        $this->validate($rules, $messages);

        $isAdmin = Auth::check() && Auth::user()->hasRole('admin');
        $creatorId = ($isAdmin && $this->instructor_id) ? $this->instructor_id : Auth::id();

        if (! $this->isEdit) {
            $plan = DivePlan::create([
                'instructor_id' => $creatorId,
                'form_template_id' => $this->template->id,
                'diver_name' => $this->diver_name,
                'status' => $this->status,
            ]);
            $this->plan = $plan;
            $this->isEdit = true;
        } else {
            $updateData = [
                'diver_name' => $this->diver_name,
                'status' => $this->status,
            ];
            if ($isAdmin && $this->instructor_id) {
                $updateData['instructor_id'] = $this->instructor_id;
            }
            $this->plan->update($updateData);
        }

        // Sync dive_plan_values
        foreach ($this->values as $fieldKey => $val) {
            DivePlanValue::updateOrCreate(
                [
                    'dive_plan_id' => $this->plan->id,
                    'field_key' => $fieldKey,
                ],
                [
                    'value' => (string) $val,
                ]
            );
        }

        session()->flash('success', __('تم حفظ الاستمارة بنجاح (SKU: :sku)', ['sku' => $this->plan->sku]));

        $this->redirect(route('plans.index'), navigate: true);
    }

    public function deletePlan(): void
    {
        if (! $this->plan && $this->planId) {
            $this->plan = DivePlan::withoutGlobalScopes()->find($this->planId);
        }

        if (! $this->plan) {
            return;
        }

        Gate::authorize('delete', $this->plan);

        $sku = $this->plan->sku;
        $this->plan->delete();

        session()->flash('success', __('تم حذف الاستمارة بنجاح (SKU: :sku)', ['sku' => $sku]));

        $this->redirect(route('plans.index'), navigate: true);
    }

    public function cancel(): void
    {
        // Safely cancel form creation or edit without saving anything
        $this->redirect(route('plans.index'), navigate: true);
    }

    public function switchTemplate(int|string $newTemplateId): void
    {
        if ($this->isEdit) {
            return;
        }

        $id = (int) $newTemplateId;
        $this->template = FormTemplate::with('fields.options')->findOrFail($id);
        $this->templateId = $this->template->id;
        $this->template_id = $this->template->id;

        // Reset and populate default values for the new template
        $this->values = [];
        $fields = $this->template->fields()->with('options')->get();

        foreach ($fields as $field) {
            if ($field->type === 'date' || $field->field_key === 'start_date' || $field->field_key === 'end_date' || str_contains(strtolower($field->field_key), 'date')) {
                $this->values[$field->field_key] = now()->format('Y-m-d');
            } else {
                $this->values[$field->field_key] = '';
            }
        }

        $firstSection = $this->template->fields->pluck('section')->filter()->first();
        $this->activeSection = $firstSection ?: 'General';
    }

    public function render()
    {
        $sections = $this->template->fields->groupBy(fn ($f) => $f->section ?: 'عام');
        $diverSuggestions = \App\Models\User::role(['diver', 'training_diver'])->pluck('name')->unique()->values()->all();
        $isAdmin = Auth::check() && Auth::user()->hasRole('admin');
        $instructorsList = $isAdmin ? \App\Models\User::role('instructor')->get(['id', 'name']) : collect();
        $availableTemplates = FormTemplate::where('is_active', true)->orderBy('sort_order')->get(['id', 'name_ar', 'name_en']);

        return view('livewire.instructor.plan-editor', [
            'sections' => $sections,
            'plan' => $this->plan,
            'template' => $this->template,
            'values' => $this->values,
            'diver_name' => $this->diver_name,
            'diverSuggestions' => $diverSuggestions,
            'instructorsList' => $instructorsList,
            'instructor_id' => $this->instructor_id,
            'status' => $this->status,
            'isEdit' => $this->isEdit,
            'activeSection' => $this->activeSection,
            'availableTemplates' => $availableTemplates,
        ])->layout('components.layouts.app');
    }
}
