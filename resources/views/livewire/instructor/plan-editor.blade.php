<div class="space-y-6" x-data="{ mobilePreviewOpen: false }">
    <!-- Top Action Banner -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-brand-50 text-brand-800 border border-brand-200 font-mono">
                    {{ ($plan ?? null) ? ($plan->sku ?: 'DP-' . $plan->id) : __('استمارة جديدة') }}
                </span>
                <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $status === 'completed' ? __('مكتمل ومعتمد') : __('مسودة') }}
                </span>
            </div>
            <h1 class="text-xl font-bold text-slate-900 mt-2">{{ app()->getLocale() === 'en' ? ($template->name_en ?: $template->name_ar) : $template->name_ar }}</h1>
            <p class="text-xs text-slate-500">{{ app()->getLocale() === 'en' ? $template->name_ar : $template->name_en }}</p>

            @if(! $isEdit)
                <!-- Quick Form Template Selector -->
                <div class="mt-3 flex flex-wrap items-center gap-2 bg-brand-50/70 border border-brand-200/60 rounded-xl px-3 py-2">
                    <label for="template_selector" class="text-xs font-bold text-brand-900 flex items-center gap-1.5 whitespace-nowrap">
                        <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>{{ __('نموذج الاستمارة المختار:') }}</span>
                    </label>
                    <select id="template_selector" 
                            wire:change="switchTemplate($event.target.value)"
                            class="touch-target text-xs font-semibold rounded-lg border-brand-300 bg-white text-slate-800 focus:ring-brand-500 focus:border-brand-500 py-1.5 ps-3 pe-8 shadow-sm">
                        @foreach($availableTemplates as $t)
                            <option value="{{ $t->id }}" {{ (int) ($templateId ?: $template_id) === (int) $t->id ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'en' ? ($t->name_en ?: $t->name_ar) : $t->name_ar }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-[11px] text-brand-700 font-medium">({{ __('إذا فتحت نموذجاً بالخطأ يمكنك تغييره فوراً من هنا دون إنشاء استمارة غير مرغوبة') }})</span>
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ url('/admin/dive-plans') }}" 
                   class="touch-target inline-flex items-center gap-1 text-xs font-semibold px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>{{ __('لوحة الإدارة') }}</span>
                </a>
            @endif

            <!-- Cancel Action (Discard & Return without saving) -->
            <button type="button" wire:click="cancel"
                    class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 transition shadow-sm cursor-pointer">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>{{ __('إلغاء وتراجع') }}</span>
            </button>

            <!-- Mobile Toggle PDF Preview -->
            <button type="button" @click="mobilePreviewOpen = !mobilePreviewOpen"
                    class="lg:hidden touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span x-text="mobilePreviewOpen ? '{{ __('إخفاء معاينة PDF') }}' : '{{ __('عرض معاينة PDF الأصلية') }}'"></span>
            </button>

            @if($isEdit && ($plan ?? null))
                <a href="{{ route('plans.export', $plan) }}" 
                   class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>{{ __('تصدير PDF') }}</span>
                </a>

                @if(auth()->user()->hasRole('admin'))
                    <button type="button" wire:click="deletePlan" wire:confirm="{{ __('هل أنت متأكد من حذف هذه الخطة بالكامل؟ لا يمكن التراجع عن هذا الإجراء.') }}"
                            class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>{{ __('حذف الاستمارة') }}</span>
                    </button>
                @endif
            @endif

            <button type="button" wire:click="save('draft')" wire:loading.attr="disabled"
                    class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 transition">
                <span>{{ __('حفظ كمسودة') }}</span>
            </button>

            <button type="button" wire:click="save('completed')" wire:loading.attr="disabled"
                    class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-5 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white transition shadow">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ __('اعتماد وحفظ نهائي') }}</span>
            </button>
        </div>
    </div>

    <!-- Main Grid: Mobile-First Stacked View (Left/Main) & Desktop Coordinate/Preview (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Field Form Section (Stacked for Mobile & Responsive) -->
        <div class="lg:col-span-7 space-y-6">
            @if(auth()->user()->hasRole('admin') && count($instructorsList ?? []) > 0)
                <div class="bg-amber-500/10 rounded-xl border border-amber-500/30 p-4">
                    <label for="admin_instructor_id" class="block text-xs font-bold text-amber-900 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>{{ __('المدرب المنشئ / المشرف على الاستمارة (صلاحية الإدارة)') }}</span>
                    </label>
                    <select id="admin_instructor_id" wire:model.live="instructor_id" 
                            class="touch-target w-full rounded-xl border-amber-300 bg-white text-sm text-slate-800 focus:ring-amber-500 focus:border-amber-500">
                        @foreach($instructorsList as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->name }} (ID: {{ $inst->id }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Sections Accordion / Cards -->
            @foreach($sections as $sectionName => $fields)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                    <div class="bg-slate-50 px-5 py-3 border-b border-slate-200 rounded-t-xl">
                        <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span>
                            <span>{{ __($sectionName) }}</span>
                        </h2>
                    </div>

                    <div class="p-5 space-y-4">
                        @foreach($fields as $field)
                            @php
                                $fieldKey = $field->field_key;
                                $masterOpts = \App\Services\MasterVariableSyncService::getOptionsForFieldKey($fieldKey);
                                $fieldOpts = $masterOpts->isNotEmpty() ? $masterOpts : $field->options;
                                $isControlled = $field->type === 'select' || $fieldOpts->isNotEmpty();
                            @endphp

                            <div class="space-y-1.5">
                                <label for="field_{{ $fieldKey }}" class="block text-xs font-semibold text-slate-700">
                                    {{ app()->getLocale() === 'en' ? ($field->label_en ?: $field->label_ar) : $field->label_ar }}
                                    <span class="text-slate-400 font-normal">({{ app()->getLocale() === 'en' ? $field->label_ar : $field->label_en }})</span>
                                    @if($field->is_diver_name)
                                        <span class="text-cyan-600 text-[10px] font-bold px-1.5 py-0.5 bg-cyan-50 rounded">
                                            {{ __('اسم الغواص للبحث السريع') }}
                                        </span>
                                    @endif
                                </label>

                                @if($isControlled)
                                    <!-- Searchable Bar Input & Select from Search Dropdown -->
                                    <div x-data="{
                                        open: false,
                                        dropUp: false,
                                        search: '',
                                        selected: @entangle('values.' . $fieldKey).live,
                                        options: {{ json_encode($fieldOpts->map(fn($opt) => [
                                            'value' => $opt->value,
                                            'label_primary' => app()->getLocale() === 'en' ? ($opt->label_en ?: $opt->label_ar) : $opt->label_ar,
                                            'label_secondary' => app()->getLocale() === 'en' ? $opt->label_ar : ($opt->label_en ?? $opt->value),
                                            'label_ar' => $opt->label_ar,
                                            'label_en' => $opt->label_en ?? '',
                                            'search_text' => mb_strtolower($opt->label_ar . ' ' . $opt->value . ' ' . ($opt->label_en ?? ''))
                                        ])->values()->all(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }},

                                        get currentLabel() {
                                            if (!this.selected) return '';
                                            const found = this.options.find(o => o.value === this.selected);
                                            return found ? found.label_primary : this.selected;
                                        },

                                        get filteredOptions() {
                                            if (!this.search || this.search.trim() === '') {
                                                return this.options;
                                            }
                                            const q = this.search.toLowerCase().trim();
                                            return this.options.filter(o => o.search_text.includes(q));
                                        },

                                        checkPosition() {
                                            this.$nextTick(() => {
                                                if (this.$refs.container) {
                                                    const rect = this.$refs.container.getBoundingClientRect();
                                                    const spaceBelow = window.innerHeight - rect.bottom;
                                                    this.dropUp = spaceBelow < 280 && rect.top > 280;
                                                }
                                            });
                                        },

                                        toggleOpen() {
                                            this.open = !this.open;
                                            if (this.open) {
                                                this.checkPosition();
                                                this.$nextTick(() => {
                                                    if (this.$refs.searchInput) this.$refs.searchInput.focus();
                                                });
                                            }
                                        },

                                        openDropdown() {
                                            this.open = true;
                                            this.search = '';
                                            this.checkPosition();
                                        },

                                        selectOption(val) {
                                            this.selected = val;
                                            this.search = '';
                                            this.open = false;
                                        },

                                        clear() {
                                            this.selected = '';
                                            this.search = '';
                                            this.open = false;
                                        }
                                    }" 
                                    x-ref="container"
                                    class="relative"
                                    :class="open ? 'z-40' : 'z-10'"
                                    @click.outside="open = false"
                                    @keydown.escape.window="open = false">

                                        <!-- Hidden Input for Form Submission -->
                                        <input type="hidden" wire:model.defer="values.{{ $fieldKey }}" :value="selected">

                                        <!-- Search Bar Input Container -->
                                        <div class="relative flex items-center">
                                            <!-- Search Icon -->
                                            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                            </div>

                                            <!-- Interactive Search Input (Acts like search bar) -->
                                            <input type="text"
                                                   x-ref="searchInput"
                                                   :value="open ? search : (currentLabel || '')"
                                                   @input="search = $event.target.value; open = true; checkPosition();"
                                                   @focus="openDropdown()"
                                                   @keydown.enter.prevent="if (filteredOptions.length > 0) selectOption(filteredOptions[0].value)"
                                                   placeholder="{{ __('ابحث بالاسم أو القيمة ثم اختر من النتائج...') }}"
                                                   class="touch-target w-full rounded-xl border border-slate-300 ps-10 pe-16 text-sm focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white placeholder-slate-400 shadow-sm transition"
                                                   autocomplete="off">

                                            <!-- Trailing Action Icons (Clear + Caret) -->
                                            <div class="absolute inset-y-0 end-0 flex items-center pe-2.5 gap-1">
                                                <button type="button" 
                                                        x-show="selected" 
                                                        x-cloak
                                                        @click.stop="clear()"
                                                        class="p-1 rounded-md text-slate-400 hover:text-red-500 hover:bg-red-50 transition"
                                                        title="{{ __('مسح الاختيار') }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                                <button type="button" 
                                                        @click="toggleOpen()"
                                                        class="p-1 rounded-md text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                                                    <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Floating Search Results Dropdown -->
                                        <div x-show="open" 
                                             x-cloak
                                             x-transition:enter="transition ease-out duration-150"
                                             x-transition:enter-start="opacity-0 translate-y-1"
                                             x-transition:enter-end="opacity-100 translate-y-0"
                                             x-transition:leave="transition ease-in duration-100"
                                             x-transition:leave-start="opacity-100 translate-y-0"
                                             x-transition:leave-end="opacity-0 translate-y-1"
                                             :class="dropUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5'"
                                             class="absolute z-50 start-0 end-0 bg-white rounded-xl shadow-2xl border border-slate-200 max-h-60 overflow-y-auto divide-y divide-slate-100 p-1">
                                            
                                            <!-- Results Header -->
                                            <div class="px-3 py-1.5 text-[11px] font-semibold text-slate-400 flex items-center justify-between bg-slate-50 rounded-lg mb-1">
                                                <span>{{ __('خيارات معتمدة من إدارة العمليات') }}</span>
                                                <span class="font-mono text-[10px]" x-text="`${filteredOptions.length} خيار`"></span>
                                            </div>

                                            <!-- Results List -->
                                            <template x-for="opt in filteredOptions" :key="opt.value">
                                                <button type="button" 
                                                        @click="selectOption(opt.value)"
                                                        class="w-full text-start px-3 py-2.5 rounded-lg text-xs transition flex items-center justify-between gap-2 group cursor-pointer"
                                                        :class="selected === opt.value ? 'bg-brand-50 text-brand-900 font-bold' : 'hover:bg-slate-100 text-slate-700'">
                                                    <div class="flex flex-col">
                                                        <span class="text-sm font-semibold" x-text="opt.label_primary"></span>
                                                        <span class="text-[11px] text-slate-400 font-mono" x-show="opt.label_secondary && opt.label_secondary !== opt.label_primary" x-text="opt.label_secondary"></span>
                                                    </div>
                                                    <span x-show="selected === opt.value" class="text-brand-600 font-bold">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    </span>
                                                </button>
                                            </template>

                                            <!-- Empty State -->
                                            <div x-show="filteredOptions.length === 0" class="p-4 text-center text-xs text-slate-400">
                                                <svg class="w-6 h-6 mx-auto mb-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>{{ __('لا توجد خيارات مطابقة لبحثك في القائمة المعتمدة') }}</span>
                                            </div>
                                        </div>

                                        <p class="text-[11px] text-slate-400 mt-1">
                                            {{ __('اكتب في شريط البحث أعلاه للتصفية، ثم اضغط على الخيار لاعتماده في الحقل.') }}
                                        </p>
                                    </div>
                                @elseif($field->is_diver_name)
                                    <!-- Searchable Diver Name Combobox (Search existing or type custom) -->
                                    <div x-data="{
                                        open: false,
                                        dropUp: false,
                                        query: @entangle('values.' . $fieldKey).live,
                                        diverList: {{ json_encode($diverSuggestions ?? [], JSON_UNESCAPED_UNICODE) }},

                                        get filtered() {
                                            if (!this.query || this.query.trim() === '') return this.diverList;
                                            const q = this.query.toLowerCase().trim();
                                            return this.diverList.filter(d => d.toLowerCase().includes(q));
                                        },

                                        checkPosition() {
                                            this.$nextTick(() => {
                                                if (this.$refs.diverContainer) {
                                                    const rect = this.$refs.diverContainer.getBoundingClientRect();
                                                    const spaceBelow = window.innerHeight - rect.bottom;
                                                    this.dropUp = spaceBelow < 220 && rect.top > 220;
                                                }
                                            });
                                        },

                                        openDropdown() {
                                            this.open = true;
                                            this.checkPosition();
                                        },

                                        pick(name) {
                                            this.query = name;
                                            this.open = false;
                                        }
                                    }" 
                                    x-ref="diverContainer"
                                    class="relative"
                                    :class="open ? 'z-40' : 'z-10'"
                                    @click.outside="open = false">
                                        <div class="relative flex items-center">
                                            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                            </div>
                                            <input type="text"
                                                   wire:model.defer="values.{{ $fieldKey }}"
                                                   x-model="query"
                                                   @focus="openDropdown()"
                                                   @input="open = true; checkPosition();"
                                                   placeholder="{{ __('ابحث عن غواص مسجل أو اكتب اسماً جديداً...') }}"
                                                   class="touch-target w-full rounded-xl border border-slate-300 ps-10 pe-10 text-sm focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white placeholder-slate-400 shadow-sm transition">
                                            <div class="absolute inset-y-0 end-0 flex items-center pe-2.5">
                                                <button type="button" x-show="query" x-cloak @click="query = ''; open = false;" class="text-slate-400 hover:text-red-500 p-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Suggested Registered Divers Dropdown -->
                                        <div x-show="open && filtered.length > 0" 
                                             x-cloak
                                             :class="dropUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5'"
                                             class="absolute z-50 start-0 end-0 bg-white rounded-xl shadow-2xl border border-slate-200 max-h-48 overflow-y-auto p-1 divide-y divide-slate-100">
                                            <div class="px-3 py-1 text-[10px] font-bold text-slate-400 uppercase bg-slate-50 rounded mb-1">
                                                {{ __('غواصون مسجلون في الأكاديمية') }}
                                            </div>
                                            <template x-for="name in filtered" :key="name">
                                                <button type="button" 
                                                        @click="pick(name)" 
                                                        class="w-full text-start px-3 py-2 text-xs rounded-lg hover:bg-slate-100 font-medium text-slate-700 flex items-center justify-between">
                                                    <span x-text="name"></span>
                                                    <span class="text-[10px] text-cyan-600 bg-cyan-50 px-1.5 py-0.5 rounded font-bold">اختيار</span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                @elseif($field->type === 'checkbox')
                                    <label class="flex items-center gap-3 touch-target cursor-pointer">
                                        <input type="checkbox" id="field_{{ $fieldKey }}" 
                                               wire:model.defer="values.{{ $fieldKey }}"
                                               class="w-5 h-5 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                                        <span class="text-sm font-medium text-slate-700">{{ __('تأكيد / نعم') }}</span>
                                    </label>
                                @elseif($field->type === 'number')
                                    <div class="relative flex items-center">
                                        <input type="number" step="any" inputmode="decimal" id="field_{{ $fieldKey }}"
                                               wire:model.defer="values.{{ $fieldKey }}"
                                               placeholder="0.00"
                                               class="touch-target w-full rounded-xl border border-slate-300 px-3.5 text-sm focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white placeholder-slate-400 shadow-sm">
                                    </div>
                                @elseif($field->type === 'date' || $fieldKey === 'start_date' || $fieldKey === 'end_date' || str_contains(strtolower($fieldKey), 'date'))
                                    <!-- Interactive Date & Calendar Picker -->
                                    <div class="relative flex items-center">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none text-brand-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <input type="date" id="field_{{ $fieldKey }}"
                                               wire:model.defer="values.{{ $fieldKey }}"
                                               onclick="this.showPicker && this.showPicker()"
                                               class="touch-target w-full rounded-xl border border-slate-300 ps-10 pe-3.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white shadow-sm cursor-pointer hover:border-brand-400 transition-colors">
                                    </div>
                                @else
                                    <div class="relative flex items-center">
                                        <input type="text" id="field_{{ $fieldKey }}"
                                               wire:model.defer="values.{{ $fieldKey }}"
                                               placeholder="{{ $field->label_ar }}"
                                               class="touch-target w-full rounded-xl border border-slate-300 px-3.5 text-sm focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-white placeholder-slate-400 shadow-sm">
                                    </div>
                                @endif

                                @error('values.' . $fieldKey)
                                    <span class="text-xs text-red-600 font-medium block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Bottom Action Footer (Cancel / Save without having to scroll up) -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
                <button type="button" wire:click="cancel"
                        class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 transition shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>{{ __('إلغاء وتراجع (دون حفظ)') }}</span>
                </button>

                <div class="flex items-center gap-2">
                    <button type="button" wire:click="save('draft')" wire:loading.attr="disabled"
                            class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 transition">
                        <span>{{ __('حفظ كمسودة') }}</span>
                    </button>

                    <button type="button" wire:click="save('completed')" wire:loading.attr="disabled"
                            class="touch-target inline-flex items-center gap-1.5 text-xs font-semibold px-5 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white transition shadow">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ __('اعتماد وحفظ نهائي') }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- PDF Preview & Visual Coordinate Inspector (Desktop Sidebar & Mobile Expandable) -->
        <div class="lg:col-span-5 space-y-4" :class="mobilePreviewOpen ? 'block' : 'hidden lg:block'">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sticky top-24">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>{{ __('معاينة وتوقيع الاستمارة الأصلية') }}</span>
                    </h3>
                    @if($plan)
                        <span class="text-[11px] font-mono text-slate-400">SKU: {{ $plan->sku }}</span>
                    @endif
                </div>

                <div class="mt-4 bg-slate-100 rounded-lg p-2 text-center text-xs text-slate-500 relative overflow-hidden">
                    @if($plan)
                        <iframe src="{{ route('plans.export', ['divePlan' => $plan->id, 'view' => 1]) }}" 
                                class="w-full h-[600px] rounded border border-slate-200 bg-white shadow-inner">
                        </iframe>
                    @else
                        <div class="py-20 flex flex-col items-center justify-center text-slate-400 gap-2">
                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <p class="font-medium text-sm text-slate-600">{{ __('احفظ الاستمارة أولاً لتفعيل المعاينة الحية لملف PDF') }}</p>
                            <p class="text-xs">{{ __('سيقوم النظام بتوليد وتوقيع النصوص العربية المطابقة للنموذج الأصلي.') }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>{{ __('محرك التوقيع: FPDI + TCPDF + Ar-PHP') }}</span>
                    <span>{{ __('دقة إخراج 100%') }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
