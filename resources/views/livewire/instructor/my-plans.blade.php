<div class="space-y-6">
    <!-- Header with Action -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('استماراتي وخطط الغوص') }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                {{ __('تظهر هنا الاستمارات والخطط التي قمت بإنشائها فقط. لا يمكنك حذف السجلات أو استعراض خطط مدربين آخرين.') }}
            </p>
        </div>

        <!-- Start New Plan Selector -->
        <!-- Start New Plan Selector with Search Combobox -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div x-data="{
                open: false,
                search: '',
                selected: @entangle('selectedTemplateId').live,
                templates: {{ json_encode($templates->map(fn($t) => [
                    'id' => (string) $t->id,
                    'name' => app()->getLocale() === 'en' ? ($t->name_en ?: $t->name_ar) : $t->name_ar,
                    'name_ar' => $t->name_ar,
                    'name_en' => $t->name_en ?? '',
                    'search_text' => mb_strtolower($t->name_ar . ' ' . ($t->name_en ?? ''))
                ])->values()->all(), JSON_UNESCAPED_UNICODE) }},
                get currentName() {
                    const found = this.templates.find(t => t.id === this.selected);
                    return found ? found.name : '';
                },
                get filtered() {
                    if (!this.search || this.search.trim() === '') return this.templates;
                    const q = this.search.toLowerCase().trim();
                    return this.templates.filter(t => t.search_text.includes(q));
                },
                pick(id) {
                    this.selected = id;
                    this.search = '';
                    this.open = false;
                }
            }" 
            class="relative min-w-[260px]"
            @click.outside="open = false">
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           :value="open ? search : currentName"
                           @input="search = $event.target.value; open = true;"
                           @focus="open = true; search = '';"
                           placeholder="{{ __('ابحث عن نموذج الاستمارة...') }}"
                           class="touch-target w-full rounded-xl border border-slate-300 ps-9 pe-8 text-sm focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white placeholder-slate-400 shadow-sm transition"
                           autocomplete="off">
                    <div class="absolute inset-y-0 end-0 flex items-center pe-2">
                        <button type="button" @click="open = !open" class="text-slate-400 hover:text-slate-600 p-1">
                            <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Dropdown -->
                <div x-show="open" 
                     x-cloak
                     class="absolute z-50 start-0 end-0 mt-1.5 bg-white rounded-xl shadow-xl border border-slate-200 max-h-56 overflow-y-auto p-1 divide-y divide-slate-100">
                    <template x-for="t in filtered" :key="t.id">
                        <button type="button" 
                                @click="pick(t.id)" 
                                class="w-full text-start px-3 py-2 text-xs rounded-lg transition flex items-center justify-between cursor-pointer"
                                :class="selected === t.id ? 'bg-brand-50 text-brand-900 font-bold' : 'hover:bg-slate-100 text-slate-700'">
                            <span x-text="t.name"></span>
                            <span x-show="selected === t.id" class="text-brand-600 font-bold">✓</span>
                        </button>
                    </template>
                </div>
            </div>

            <button type="button" wire:click="startNewPlan" 
                    class="touch-target inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm transition text-sm cursor-pointer whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>{{ __('إنشاء استمارة جديدة') }}</span>
            </button>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <input type="text" wire:model.live.debounce.300ms="search" 
                   placeholder="{{ __('ابحث برمز SKU (مثال: DP-1001) أو اسم الغواص...') }}"
                   class="touch-target w-full rounded-lg border-slate-300 pl-10 pr-4 text-sm focus:ring-brand-500 focus:border-brand-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <select wire:model.live="statusFilter" class="touch-target text-sm rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:w-48">
            <option value="">{{ __('كل الحالات') }}</option>
            <option value="draft">{{ __('مسودة') }}</option>
            <option value="completed">{{ __('مكتمل ومعتمد') }}</option>
        </select>

        @if(auth()->user()->hasRole('admin') && count($instructors ?? []) > 0)
            <select wire:model.live="instructorFilter" class="touch-target text-sm rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:w-52">
                <option value="">{{ __('كل المدربين (All Instructors)') }}</option>
                @foreach($instructors as $inst)
                    <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                @endforeach
            </select>
        @endif
    </div>

    <!-- Mobile Stacked Cards (Visible on mobile screens < 768px) -->
    <div class="block md:hidden space-y-3">
        @forelse($plans as $plan)
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-brand-50 text-brand-800 border border-brand-200">
                        {{ $plan->sku ?: 'DP-' . $plan->id }}
                    </span>
                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $plan->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $plan->status === 'completed' ? __('مكتمل') : __('مسودة') }}
                    </span>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-slate-900">{{ $plan->diver_name ?: __('غواص غير محدد') }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ app()->getLocale() === 'en' ? ($plan->formTemplate->name_en ?: $plan->formTemplate->name_ar) : $plan->formTemplate->name_ar }}</p>
                    @if(auth()->user()->hasRole('admin') && $plan->instructor)
                        <p class="text-xs text-brand-700 font-medium mt-1">👤 {{ __('المدرب') }}: {{ $plan->instructor->name }}</p>
                    @endif
                    <p class="text-xs text-slate-400 mt-1">{{ $plan->created_at->format('Y-m-d H:i') }}</p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 flex-wrap">
                    <a href="{{ route('plans.edit', $plan) }}" 
                       class="touch-target inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>{{ __('تعديل') }}</span>
                    </a>
                    <a href="{{ route('plans.export', ['divePlan' => $plan->id, 'view' => 1]) }}" target="_blank"
                       class="touch-target inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span>{{ __('معاينة') }}</span>
                    </a>
                    <a href="{{ route('plans.export', $plan) }}" 
                       class="touch-target inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>{{ __('تصدير PDF') }}</span>
                    </a>
                    @if(auth()->user()->hasRole('admin'))
                        <button type="button" wire:click="deletePlan({{ $plan->id }})" 
                                wire:confirm="{{ __('هل أنت متأكد من حذف هذه الخطة؟ سيتم نقلها إلى المحذوفات.') }}"
                                class="touch-target inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>{{ __('حذف') }}</span>
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl p-8 text-center text-slate-500 border border-slate-200">
                {{ __('لا توجد استمارات مسجلة مطابقة لبحثك.') }}
            </div>
        @endforelse
    </div>

    <!-- Desktop Data Table (Visible on screens >= 768px) -->
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-slate-700 text-xs font-semibold">
                <tr>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('SKU') }}</th>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('نموذج الاستمارة') }}</th>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('اسم الغواص') }}</th>
                    @if(auth()->user()->hasRole('admin'))
                        <th scope="col" class="px-6 py-3 text-start">{{ __('المدرب') }}</th>
                    @endif
                    <th scope="col" class="px-6 py-3 text-start">{{ __('التاريخ') }}</th>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('الحالة') }}</th>
                    <th scope="col" class="px-6 py-3 text-end">{{ __('الإجراءات') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($plans as $plan)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-brand-50 text-brand-800 border border-brand-200 font-mono">
                                {{ $plan->sku ?: 'DP-' . $plan->id }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-800 font-medium">
                            {{ app()->getLocale() === 'en' ? ($plan->formTemplate->name_en ?: $plan->formTemplate->name_ar) : $plan->formTemplate->name_ar }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-900 font-bold">
                            {{ $plan->diver_name ?: '—' }}
                        </td>
                        @if(auth()->user()->hasRole('admin'))
                            <td class="px-6 py-4 whitespace-nowrap text-slate-700 text-xs font-semibold">
                                {{ $plan->instructor?->name ?: '-' }}
                            </td>
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 text-xs">
                            {{ $plan->created_at->format('Y-m-d H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $plan->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $plan->status === 'completed' ? __('مكتمل') : __('مسودة') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-end space-x-2 rtl:space-x-reverse">
                            <a href="{{ route('plans.edit', $plan) }}" 
                               class="text-xs font-semibold px-2.5 py-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                {{ __('تعديل') }}
                            </a>
                            <a href="{{ route('plans.export', ['divePlan' => $plan->id, 'view' => 1]) }}" target="_blank"
                               class="text-xs font-semibold px-2.5 py-1.5 rounded-md bg-cyan-50 hover:bg-cyan-100 text-cyan-800 transition">
                                {{ __('معاينة') }}
                            </a>
                            <a href="{{ route('plans.export', $plan) }}" 
                               class="text-xs font-semibold px-3 py-1.5 rounded-md bg-brand-600 hover:bg-brand-700 text-white transition shadow-sm">
                                {{ __('تصدير PDF') }}
                            </a>
                            @if(auth()->user()->hasRole('admin'))
                                <button type="button" wire:click="deletePlan({{ $plan->id }})" 
                                        wire:confirm="{{ __('هل أنت متأكد من حذف هذه الخطة؟ سيتم نقلها إلى المحذوفات.') }}"
                                        class="text-xs font-semibold px-2.5 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 transition">
                                    {{ __('حذف') }}
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->hasRole('admin') ? '7' : '6' }}" class="px-6 py-12 text-center text-slate-400">
                            {{ __('لا توجد استمارات مسجلة حالياً.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4 border-t border-slate-100">
            {{ $plans->links() }}
        </div>
    </div>
</div>
