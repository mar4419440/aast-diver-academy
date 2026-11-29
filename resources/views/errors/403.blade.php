<!DOCTYPE html>
<html dir="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection() }}" lang="{{ app()->getLocale() }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('غير مصرح بالدخول (403 Forbidden)') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full flex items-center justify-center p-4 bg-slate-50 text-slate-800">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-200 p-8 text-center space-y-5">
        <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-red-600 bg-red-50 px-2.5 py-1 rounded-full">
                HTTP 403 Forbidden
            </span>
            <h1 class="text-xl font-bold text-slate-900 mt-3">{{ __('عذراً، غير مصرح لك بالوصول إلى هذه الصفحة') }}</h1>
            <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                {{ __('حسابك لا يمتلك الصلاحية الكافية لعرض هذه الاستمارة أو هذا القسم. وفقاً للوائح الأكاديمية الصارمة، يُحظر على الغواصين الاطلاع على نماذج وخطط الغوص، ولا يحق للمدربين سوى تعديل خططهم الخاصة فقط.') }}
            </p>
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('library.index') }}" 
               class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                {{ __('الانتقال للمكتبة') }}
            </a>
            <a href="{{ url('/') }}" 
               class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold transition shadow">
                {{ __('الرئيسية') }}
            </a>
        </div>
    </div>
</body>
</html>
