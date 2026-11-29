<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ __('مكتبة المراجع والكتب الرقمية للغواصين') }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                {{ __('تصفح المراجع التدريبية، جداول تقليل الضغط، وكتيبات العمليات البحرية المخصصة لمستواك.') }}
            </p>
        </div>

        <div class="w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search" 
                   placeholder="{{ __('ابحث عن كتاب أو دليل...') }}"
                   class="touch-target w-full rounded-lg border-slate-300 text-sm focus:ring-brand-500 focus:border-brand-500">
        </div>
    </div>

    <!-- Reader Modal / Overlay -->
    @if($readingBook)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-2 sm:p-4">
            <div class="bg-white w-full max-w-5xl rounded-2xl shadow-2xl flex flex-col h-[90vh] overflow-hidden">
                <!-- Modal Header -->
                <div class="bg-slate-900 text-white px-5 py-3.5 flex items-center justify-between border-b border-slate-800">
                    <div>
                        <h3 class="font-bold text-sm sm:text-base">{{ app()->getLocale() === 'en' ? ($readingBook->title_en ?: $readingBook->title_ar) : $readingBook->title_ar }}</h3>
                        <p class="text-xs text-slate-400">{{ app()->getLocale() === 'en' ? $readingBook->title_ar : $readingBook->title_en }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($readingBook->allow_download)
                            <a href="{{ route('library.download', $readingBook) }}" 
                               class="touch-target inline-flex items-center gap-1 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>{{ __('تحميل PDF') }}</span>
                            </a>
                        @endif

                        <button wire:click="closeReader" 
                                class="touch-target p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- PDF Viewer (PDF.js / browser embedded with pinch-zoom) -->
                <div class="flex-1 bg-slate-100 p-2 overflow-hidden relative">
                    <iframe src="{{ route('library.stream', $readingBook) }}" 
                            class="w-full h-full rounded border border-slate-200 bg-white">
                    </iframe>
                </div>
            </div>
        </div>
    @endif

    <!-- Books Grid (Mobile-First Responsive) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($books as $book)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                <!-- Book Cover Graphic -->
                <div class="bg-gradient-to-br from-brand-900 to-cyan-900 h-44 p-6 flex flex-col justify-between text-white relative">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-white/20 backdrop-blur-sm px-2.5 py-1 rounded-full">
                            {{ __('مرجع معتمد') }}
                        </span>
                        @if($book->allow_download)
                            <span class="text-[10px] font-semibold bg-emerald-500/80 text-white px-2 py-0.5 rounded">
                                {{ __('متاح للتحميل') }}
                            </span>
                        @else
                            <span class="text-[10px] font-semibold bg-slate-700/80 text-slate-200 px-2 py-0.5 rounded">
                                {{ __('قراءة فقط') }}
                            </span>
                        @endif
                    </div>
                    <div>
                        <svg class="w-8 h-8 text-cyan-400 mb-2 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <h3 class="font-bold text-base leading-snug line-clamp-2">{{ app()->getLocale() === 'en' ? ($book->title_en ?: $book->title_ar) : $book->title_ar }}</h3>
                    </div>
                </div>

                <!-- Book Body & Actions -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <p class="text-xs text-slate-500 font-medium">{{ app()->getLocale() === 'en' ? $book->title_ar : $book->title_en }}</p>
                        <div class="mt-2 flex flex-wrap gap-1">
                            @foreach($book->roles as $role)
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                                    {{ $role->role_name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
                        <button wire:click="openBook({{ $book->id }})" 
                                class="touch-target flex-1 inline-flex items-center justify-center gap-1.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-xs py-2 px-3 rounded-lg transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>{{ __('قراءة الكتاب') }}</span>
                        </button>

                        @if($book->allow_download)
                            <a href="{{ route('library.download', $book) }}" 
                               class="touch-target p-2 text-slate-500 hover:text-brand-600 hover:bg-brand-50 rounded-lg border border-slate-200 transition" 
                               title="{{ __('تحميل النسخة الإلكترونية') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-12 text-center text-slate-400 border border-slate-200">
                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <p class="font-medium text-slate-600 text-sm">{{ __('لا توجد كتب متاحة لدورك حالياً.') }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ __('يتم تعيين المراجع المصرح بها من قِبل إدارة الأكاديمية.') }}</p>
            </div>
        @endforelse
    </div>
</div>
