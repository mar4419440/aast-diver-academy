<!DOCTYPE html>
<html dir="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection() }}" lang="{{ app()->getLocale() }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ __('الأكاديمية العربية للعلوم والتكنولوجيا والنقل البحري — معهد الغوص والعمليات البحرية') }} | AAST Divers Academy</title>
    
    <!-- Tailwind CSS via CDN with plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        }
                    }
                }
            }
        }
    </script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', 'Inter', system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-full flex flex-col bg-slate-950 text-slate-100 antialiased selection:bg-cyan-500 selection:text-white">

    <!-- Top Announcement Bar -->
    <div class="bg-gradient-to-r from-cyan-950 via-brand-900 to-blue-950 border-b border-cyan-800/40 text-[11px] font-medium text-cyan-200 py-1.5 px-4 text-center flex items-center justify-center gap-2">
        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span>{{ __('الأكاديمية العربية للعلوم والتكنولوجيا والنقل البحري — كلية النقل البحري والتكنولوجيا • معهد الغوص المعتمد دولياً') }}</span>
    </div>

    <!-- Navigation Bar -->
    <header class="sticky top-0 z-50 bg-slate-900/90 backdrop-blur-md border-b border-slate-800 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Brand / Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-900 to-slate-900 p-1.5 flex items-center justify-center border border-cyan-500/30 shadow-lg shadow-cyan-500/10 group-hover:border-cyan-400 transition">
                            <img src="{{ asset('images/logo-white.png') }}" alt="AAST Divers Academy Logo" class="w-10 h-10 object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-base font-extrabold text-white tracking-tight flex items-center gap-1.5">
                                <span>AAST</span>
                                <span class="text-cyan-400">Divers Academy</span>
                            </span>
                            <span class="text-[11px] font-semibold text-slate-400 hidden sm:inline-block">
                                {{ __('معهد الغوص والعمليات البحرية المعتمد') }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Nav Links -->
                <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-300">
                    <a href="#hero" class="hover:text-cyan-400 transition">{{ __('الرئيسية') }}</a>
                    <a href="#features" class="hover:text-cyan-400 transition">{{ __('منظومة الغوص') }}</a>
                    <a href="#forms" class="hover:text-cyan-400 transition">{{ __('النماذج والاستمارات') }}</a>
                    <a href="#accreditations" class="hover:text-cyan-400 transition">{{ __('الاعتمادات الدولية') }}</a>
                    <a href="{{ route('library.index') }}" class="hover:text-cyan-400 transition">{{ __('المكتبة الرقمية') }}</a>
                </nav>

                <!-- Actions: Language & Login -->
                <div class="flex items-center gap-3">
                    <!-- Bilingual Switcher -->
                    <div class="flex items-center bg-slate-800 p-0.5 rounded-xl border border-slate-700 text-xs font-bold">
                        <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL('ar') }}"
                           class="px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'ar' ? 'bg-cyan-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">
                            عربي
                        </a>
                        <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL('en') }}"
                           class="px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'en' ? 'bg-cyan-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">
                            EN
                        </a>
                    </div>

                    @auth
                        @php
                            $dashboardUrl = auth()->user()->hasRole('admin') ? url('/admin') : (auth()->user()->hasRole('instructor') ? route('plans.index') : route('library.index'));
                        @endphp
                        <a href="{{ $dashboardUrl }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-cyan-600/20 transition flex items-center gap-2">
                            <span>{{ __('لوحة التحكم') }}</span>
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-cyan-600/20 transition flex items-center gap-2">
                            <span>{{ __('دخول البوابة الموحدة') }}</span>
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="hero" class="relative overflow-hidden pt-12 pb-24 md:py-28 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950">
        
        <!-- Oceanic Ambient Light & Glows -->
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-10 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[500px] bg-brand-900/15 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left/Right Column: Hero Text Content -->
                <div class="lg:col-span-7 space-y-7 text-center lg:text-start rtl:lg:text-right">
                    
                    <!-- Academy Certification Pill -->
                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-slate-800/80 border border-slate-700/80 shadow-md">
                        <span class="flex h-2.5 w-2.5 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-cyan-500"></span>
                        </span>
                        <span class="text-xs font-bold text-cyan-300 tracking-wide uppercase">
                            {{ __('معايير السلامة البحرية الدولية • ADCI & IDSA Certified') }}
                        </span>
                    </div>

                    <!-- Main Hero Headline -->
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight sm:leading-none">
                        <span>{{ __('المنظومة الأكاديمية الذكية') }}</span><br>
                        <span class="bg-gradient-to-r from-cyan-400 via-sky-300 to-blue-400 bg-clip-text text-transparent">
                            {{ __('لإدارة واعتماد خطط الغوص') }}
                        </span>
                    </h1>

                    <!-- Hero Subtitle Description -->
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        {{ __('بوابة الأكاديمية العربية للعلوم والتكنولوجيا والنقل البحري لتوثيق عمليات الغوص التجاري والتقني، استيفاء استمارات الطوارئ، ومكتبة المراجع والمناهج البحرية المعتمدة رسمياً.') }}
                    </p>

                    <!-- Call To Action Buttons -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="{{ route('login') }}" 
                           class="px-7 py-4 rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-extrabold text-sm shadow-xl shadow-cyan-500/25 transition transform active:scale-95 flex items-center gap-3">
                            <span>{{ __('دخول بوابة العمليات') }}</span>
                            <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>

                        <a href="{{ route('library.index') }}" 
                           class="px-6 py-4 rounded-2xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700 text-slate-200 font-bold text-sm shadow-lg transition flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span>{{ __('استعراض المكتبة الرقمية') }}</span>
                        </a>
                    </div>

                    <!-- Live Key Metrics Row -->
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-800/80 max-w-xl mx-auto lg:mx-0 text-center lg:text-start rtl:lg:text-right">
                        <div>
                            <div class="text-2xl sm:text-3xl font-black text-cyan-400">8+</div>
                            <div class="text-xs text-slate-400 font-semibold">{{ __('نماذج واستمارات غوص معتمدة') }}</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-black text-emerald-400">100%</div>
                            <div class="text-xs text-slate-400 font-semibold">{{ __('مطابقة لمعايير ISO و ADCI') }}</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-black text-blue-400">24/7</div>
                            <div class="text-xs text-slate-400 font-semibold">{{ __('وصول رقمي وتصدير PDF فوري') }}</div>
                        </div>
                    </div>

                </div>

                <!-- Right/Left Column: Visual Interactive Plan Card Mockup -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md w-full bg-slate-900/90 rounded-3xl border border-slate-700/80 shadow-2xl p-6 backdrop-blur-xl space-y-5">
                        
                        <!-- Header with AAST Crest & Badge -->
                        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('images/logo-white.png') }}" alt="AAST Logo" class="w-10 h-10 object-contain">
                                <div>
                                    <h2 class="text-sm font-bold text-white">{{ __('خطة غوص معتمدة') }}</h2>
                                    <p class="text-[11px] text-cyan-400 font-mono">SKU: DP-1002 • ISO Certified</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-bold">
                                {{ __('معتمد ونشط') }}
                            </span>
                        </div>

                        <!-- Mock Form Interactive Fields -->
                        <div class="space-y-3 text-xs">
                            <div class="bg-slate-800/80 p-3 rounded-xl border border-slate-700/60 flex items-center justify-between">
                                <span class="text-slate-400">{{ __('موقع الغوص (Site Location):') }}</span>
                                <span class="font-bold text-white">{{ __('مقر الأكاديمية — أبو قير') }}</span>
                            </div>

                            <div class="bg-slate-800/80 p-3 rounded-xl border border-slate-700/60 flex items-center justify-between">
                                <span class="text-slate-400">{{ __('المهمة والتدريب (Task):') }}</span>
                                <span class="font-bold text-cyan-300">SCUBA — Open Circuit</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="bg-slate-800/80 p-3 rounded-xl border border-slate-700/60">
                                    <span class="text-slate-400 block text-[10px]">{{ __('العمق (Depth):') }}</span>
                                    <span class="font-extrabold text-white text-sm">30 Meters</span>
                                </div>
                                <div class="bg-slate-800/80 p-3 rounded-xl border border-slate-700/60">
                                    <span class="text-slate-400 block text-[10px]">{{ __('مخلوط الغاز (Gas Mixture):') }}</span>
                                    <span class="font-extrabold text-cyan-400 text-sm">Air / Nitrox</span>
                                </div>
                            </div>

                            <div class="bg-slate-800/80 p-3 rounded-xl border border-slate-700/60 flex items-center justify-between">
                                <span class="text-slate-400">{{ __('مشرف الغوص (Supervisor):') }}</span>
                                <span class="font-bold text-white">{{ __('كابتن / إسلام مرسي') }}</span>
                            </div>
                        </div>

                        <!-- Mock Action Footer -->
                        <div class="pt-3 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ __('تطابق الإحداثيات والدمغ الرقمي') }}</span>
                            </span>
                            <div class="px-3 py-1.5 rounded-lg bg-cyan-600/20 text-cyan-400 border border-cyan-500/30 text-xs font-bold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>PDF Ready</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- KEY PILLARS / FEATURES SECTION -->
    <section id="features" class="py-20 bg-slate-900 border-y border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <span class="text-xs font-bold text-cyan-400 tracking-wider uppercase">
                    {{ __('المعايير المعتمدة لعمليات الغوص') }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white">
                    {{ __('منظومة متكاملة لإدارة الغوص الأكاديمي والميداني') }}
                </h2>
                <p class="text-sm sm:text-base text-slate-400">
                    {{ __('صُممت المنظومة خصيصاً لتلبية متطلبات المنظمات الدولية للغوص التجاري والتعليمي وتوفير أعلى درجات الأمان والسلامة المهنية.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Feature 1 -->
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/60 hover:border-cyan-500/50 transition group space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 flex items-center justify-center group-hover:scale-110 transition transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">{{ __('نماذج واستمارات تفاعلية') }}</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ __('8 استمارات رسمية تشمل خطط الغوص، سجلات الغطسات، ساعات المسبح، ونماذج التقييم العملي والنظري.') }}
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/60 hover:border-cyan-500/50 transition group space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center group-hover:scale-110 transition transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">{{ __('خطط واستجابة الطوارئ') }}</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ __('إدارة شاملة لخطط طوارئ مواقع الغوص، أرقام غرف الضغط، المستشفيات البحرية، وفرق الدعم والإنقاذ.') }}
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/60 hover:border-cyan-500/50 transition group space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center group-hover:scale-110 transition transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">{{ __('مكتبة المراجع والمناهج') }}</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ __('مكتبة رقمية مخصصة للغواصين والمتدربين تتيح القراءة المباشرة وتنزيل كتب ومناهج الغوص المعتمدة.') }}
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/60 hover:border-cyan-500/50 transition group space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center group-hover:scale-110 transition transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">{{ __('المتغيرات والتحكم المركزي') }}</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ __('قاموس مركزي للمتغيرات (أرقام الدورات، المشرفين، مواقع الغوص) مع بحث لحظي ومزامنة مباشرة مع المدربين.') }}
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- OFFICIAL ACCREDITATIONS & PARTNERS STRIP -->
    <section id="accreditations" class="py-14 bg-slate-950 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                {{ __('الاعتمادات والهيئات الدولية المنظمة للغوص والسلامة البحرية') }}
            </h4>

            <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-14 opacity-80 hover:opacity-100 transition">
                <div class="flex items-center gap-2 p-3 bg-white rounded-xl shadow-md">
                    <img src="{{ asset('images/adci-logo.jpg') }}" alt="ADCI Logo" class="h-10 w-auto object-contain">
                    <span class="text-xs font-bold text-slate-900 font-mono">ADCI Member</span>
                </div>

                <div class="flex items-center gap-2 p-3 bg-white rounded-xl shadow-md">
                    <img src="{{ asset('images/idsa-logo.png') }}" alt="IDSA Logo" class="h-10 w-auto object-contain">
                    <span class="text-xs font-bold text-slate-900 font-mono">IDSA Certified</span>
                </div>

                <div class="flex items-center gap-2 p-3 bg-white rounded-xl shadow-md">
                    <img src="{{ asset('images/eams-logo.jpg') }}" alt="EAMS Maritime Safety Logo" class="h-10 w-auto object-contain">
                    <span class="text-xs font-bold text-slate-900">{{ __('سلامة الملاحة البحرية') }}</span>
                </div>

                <div class="flex items-center gap-2 p-3 bg-white rounded-xl shadow-md">
                    <img src="{{ asset('images/dnv-iso-logo.png') }}" alt="DNV ISO Logo" class="h-10 w-auto object-contain">
                    <span class="text-xs font-bold text-slate-900 font-mono">ISO 9001 / 45001</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER WITH GENCODE CREDIT & COPYRIGHT -->
    <footer class="bg-slate-950 border-t border-slate-800/80 py-8 text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-5 text-center sm:text-start">
            
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-white.png') }}" alt="AAST Divers Academy" class="w-7 h-7 object-contain">
                <div>
                    <span class="font-extrabold text-slate-200">AAST Divers Academy</span>
                    <span class="block text-[11px] text-slate-400">{{ __('الأكاديمية العربية للعلوم والتكنولوجيا والنقل البحري — معهد الغوص') }}</span>
                </div>
            </div>

            <div class="text-slate-400 text-center">
                <span>{{ __('جميع الحقوق محفوظة لدى GenCode') }} &copy; {{ date('Y') }}</span>
                <span class="mx-1.5 text-slate-600">•</span>
                <span class="font-medium">All rights reserved at GenCode</span>
            </div>

            <div>
                <a href="https://gen-code.gamer.gd/?i=1" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-slate-900 hover:bg-slate-800 border border-slate-700 text-cyan-400 hover:text-cyan-300 font-bold transition shadow-sm group">
                    <span>Created by GenCode</span>
                    <svg class="w-3.5 h-3.5 text-cyan-400 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            </div>

        </div>
    </footer>

</body>
</html>
