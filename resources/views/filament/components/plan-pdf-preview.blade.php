@php
    $record = $getRecord();
@endphp

@if($record && $record->id)
    <div class="space-y-4 rounded-xl border border-slate-200 bg-slate-50 p-4 shadow-inner dark:border-slate-700 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3 dark:border-slate-700">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-md bg-primary-50 px-2.5 py-1 text-xs font-bold text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                    {{ $record->sku ?: 'DP-' . $record->id }}
                </span>
                <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                    معاينة ملف PDF المدمج (Live Overlay Preview)
                </h4>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('plans.edit', $record) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-700 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>فتح في المحرر التفاعلي مع PDF</span>
                </a>

                <a href="{{ route('plans.export', ['divePlan' => $record->id, 'view' => 1]) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-primary-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-primary-700 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>فتح PDF في نافذة جديدة</span>
                </a>
            </div>
        </div>

        <div class="relative w-full overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm dark:border-slate-700" style="height: 680px;">
            <iframe 
                src="{{ route('plans.export', ['divePlan' => $record->id, 'view' => 1]) }}#toolbar=1&navpanes=0" 
                class="h-full w-full border-0"
                loading="lazy"
                title="معاينة PDF المدمج">
            </iframe>
        </div>
    </div>
@else
    <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700">
        سيتم تفعيل معاينة PDF التلقائية بعد حفظ الاستمارة.
    </div>
@endif
