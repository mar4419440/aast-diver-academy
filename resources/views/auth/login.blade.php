<!DOCTYPE html>
<html dir="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection() }}" lang="{{ app()->getLocale() }}" class="h-full bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('تسجيل الدخول — معهد الغوص بالأكاديمية البحرية (AAST)') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-full flex flex-col justify-center items-center p-4 bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950 text-slate-100 antialiased selection:bg-cyan-500 selection:text-white">

    <div class="max-w-md w-full bg-slate-900/90 backdrop-blur-xl rounded-3xl shadow-2xl border border-slate-800 p-6 sm:p-8 space-y-6 relative overflow-hidden">
        
        <!-- Subtle Glow Effect -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Top Header & Language Switcher -->
        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-cyan-400 animate-pulse"></span>
                <span class="text-[11px] font-bold text-slate-300 tracking-wider uppercase">
                    AAST Divers Academy Operations
                </span>
            </div>

            <!-- Language Switcher -->
            <div class="flex items-center gap-1 bg-slate-800/80 p-1 rounded-xl border border-slate-700/60 text-xs font-bold">
                <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL('ar') }}"
                   class="px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'ar' ? 'bg-cyan-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">
                    عربي
                </a>
                <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL('en') }}"
                   class="px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'en' ? 'bg-cyan-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">
                    EN
                </a>
            </div>
        </div>

        <!-- Logo & Title -->
        <div class="text-center pt-2">
            <div class="w-20 h-20 mx-auto mb-3 p-2 bg-slate-800/90 rounded-2xl border border-slate-700 flex items-center justify-center shadow-xl shadow-cyan-500/10">
                <img src="{{ asset('images/logo-white.png') }}" alt="AAST Divers Academy Logo" class="w-16 h-16 object-contain">
            </div>
            <h1 class="text-xl font-extrabold text-white tracking-tight flex flex-col items-center justify-center gap-1">
                <span>{{ __('الأكاديمية العربية للعلوم والتكنولوجيا والنقل البحري') }}</span>
                <span class="text-sm font-bold text-cyan-400">AAST Divers Academy</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                {{ __('بوابة الدخول الموحدة لمعهد الغوص والعمليات البحرية') }}
            </p>
        </div>

        <!-- Errors Alert -->
        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-500/15 border border-red-500/30 text-red-300 text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-300 mb-1.5">
                    {{ __('البريد الإلكتروني') }}
                </label>
                <div class="relative">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="name@aast.edu"
                           class="w-full text-sm rounded-xl bg-slate-800/90 border border-slate-700 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 text-white placeholder-slate-500 p-3 transition">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-300 mb-1.5">
                    {{ __('كلمة المرور') }}
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                           placeholder="••••••••"
                           class="w-full text-sm rounded-xl bg-slate-800/90 border border-slate-700 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 text-white placeholder-slate-500 p-3 transition">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-800 border-slate-700 text-cyan-600 focus:ring-cyan-500 focus:ring-offset-slate-900">
                    <span class="text-slate-300">{{ __('تذكر تسجيل دخولي') }}</span>
                </label>
            </div>

            <button type="submit" 
                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-extrabold text-sm shadow-lg shadow-cyan-600/30 transition duration-150 transform active:scale-[0.99] flex items-center justify-center gap-2">
                <span>{{ __('دخول للنظام والتوجيه التلقائي') }}</span>
                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <!-- Quick Demo Accounts Grid (Click to Autofill) -->
        <div class="pt-4 border-t border-slate-800/80 space-y-2.5">
            <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                <span>{{ __('حسابات الاختبار التجريبية (اضغط للتعبئة الفورية):') }}</span>
                <span class="text-cyan-400 font-mono">password</span>
            </div>

            <div class="grid grid-cols-2 gap-2 text-xs">
                <!-- Admin Button -->
                <button type="button" onclick="fillCreds('admin@aast.edu', 'password')"
                        class="p-2.5 rounded-xl bg-slate-800/70 hover:bg-slate-700/80 border border-slate-700/80 text-right rtl:text-right ltr:text-left transition group">
                    <div class="flex items-center justify-between mb-0.5">
                        <span class="font-bold text-amber-400 group-hover:text-amber-300">{{ __('👑 Admin (الإدارة)') }}</span>
                        <span class="text-[10px] text-slate-500 font-mono">/admin</span>
                    </div>
                    <div class="text-[11px] text-slate-400 truncate font-mono">admin@aast.edu</div>
                </button>

                <!-- Instructor Button -->
                <button type="button" onclick="fillCreds('instructor1@aast.edu', 'password')"
                        class="p-2.5 rounded-xl bg-slate-800/70 hover:bg-slate-700/80 border border-slate-700/80 text-right rtl:text-right ltr:text-left transition group">
                    <div class="flex items-center justify-between mb-0.5">
                        <span class="font-bold text-cyan-400 group-hover:text-cyan-300">{{ __('🤿 Instructor (المدرب)') }}</span>
                        <span class="text-[10px] text-slate-500 font-mono">/plans</span>
                    </div>
                    <div class="text-[11px] text-slate-400 truncate font-mono">instructor1@aast.edu</div>
                </button>

                <!-- Diver Button -->
                <button type="button" onclick="fillCreds('diver@aast.edu', 'password')"
                        class="p-2.5 rounded-xl bg-slate-800/70 hover:bg-slate-700/80 border border-slate-700/80 text-right rtl:text-right ltr:text-left transition group">
                    <div class="flex items-center justify-between mb-0.5">
                        <span class="font-bold text-emerald-400 group-hover:text-emerald-300">{{ __('🌊 Diver (غواص)') }}</span>
                        <span class="text-[10px] text-slate-500 font-mono">/library</span>
                    </div>
                    <div class="text-[11px] text-slate-400 truncate font-mono">diver@aast.edu</div>
                </button>

                <!-- Training Diver Button -->
                <button type="button" onclick="fillCreds('training@aast.edu', 'password')"
                        class="p-2.5 rounded-xl bg-slate-800/70 hover:bg-slate-700/80 border border-slate-700/80 text-right rtl:text-right ltr:text-left transition group">
                    <div class="flex items-center justify-between mb-0.5">
                        <span class="font-bold text-indigo-400 group-hover:text-indigo-300">{{ __('📖 Trainee (متدرب)') }}</span>
                        <span class="text-[10px] text-slate-500 font-mono">/library</span>
                    </div>
                    <div class="text-[11px] text-slate-400 truncate font-mono">training@aast.edu</div>
                </button>
            </div>
        </div>

    </div>

    <!-- Footer Note -->
    <div class="mt-6 text-center text-xs text-slate-400 space-y-2.5">
        <p>
            <span>&copy; {{ date('Y') }} {{ __('جميع الحقوق محفوظة لدى GenCode') }}</span>
            <span class="mx-1 text-slate-600">•</span>
            <span>All rights reserved at GenCode</span>
        </p>
        <div>
            <a href="https://gen-code.gamer.gd/?i=1" target="_blank" rel="noopener noreferrer" 
               class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700 text-cyan-400 hover:text-cyan-300 font-bold transition shadow group">
                <span>Created by GenCode</span>
                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition transform text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    </div>

    <script>
        function fillCreds(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
