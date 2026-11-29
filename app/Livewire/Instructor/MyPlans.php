<?php

namespace App\Livewire\Instructor;

use App\Models\DivePlan;
use App\Models\FormTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class MyPlans extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $instructorFilter = '';
    public string $selectedTemplateId = '';

    public function mount(): void
    {
        if (empty($this->selectedTemplateId)) {
            $this->selectedTemplateId = (string) (FormTemplate::where('is_active', true)->orderBy('sort_order')->value('id') ?? '');
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingInstructorFilter(): void
    {
        $this->resetPage();
    }

    public function startNewPlan(): void
    {
        $templateId = $this->selectedTemplateId ?: FormTemplate::where('is_active', true)->orderBy('sort_order')->value('id');
        if ($templateId) {
            $this->redirect(route('plans.create', ['template_id' => $templateId]));
        }
    }

    public function deletePlan(int $id): void
    {
        $plan = DivePlan::withoutGlobalScopes()->findOrFail($id);
        Gate::authorize('delete', $plan);

        $sku = $plan->sku ?: 'DP-' . $plan->id;
        $plan->delete();

        session()->flash('success', __('تم حذف الاستمارة بنجاح (:sku)', ['sku' => $sku]));
    }

    public function render()
    {
        // InstructorDivePlanScope automatically guarantees only auth user's plans are returned for instructors
        // Admins can see all plans and filter by instructor
        $plans = DivePlan::query()
            ->with(['formTemplate', 'instructor'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('sku', 'like', '%' . $this->search . '%')
                        ->orWhere('diver_name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->instructorFilter, function ($query) {
                $query->where('instructor_id', $this->instructorFilter);
            })
            ->latest()
            ->paginate(10);

        $templates = FormTemplate::where('is_active', true)->orderBy('sort_order')->get();
        $instructors = Auth::user()->hasRole('admin') ? \App\Models\User::role('instructor')->get(['id', 'name']) : collect();

        return view('livewire.instructor.my-plans', [
            'plans' => $plans,
            'templates' => $templates,
            'instructors' => $instructors,
        ])->layout('components.layouts.app');
    }
}
