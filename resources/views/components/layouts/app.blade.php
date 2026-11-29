<!DOCTYPE html>
<html dir="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection() }}" lang="{{ app()->getLocale() }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'GenCode Diving Platform') }}</title>
    
    <!-- Tailwind & Livewire styles -->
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
                        }
                    }
                }
            }
        }
    </script>
    @livewireStyles
    <style>
        /* Responsive scaling and tap targets */
        :root {
            --scale: 1;
        }
        .touch-target {
            min-height: 44px;
        }
        [dir="rtl"] {
            text-align: right;
        }
    </style>
</head>
<body class="h-full flex flex-col font-sans antialiased text-slate-900 bg-slate-50">
    <!-- Main Top Navigation -->
    <header class="bg-brand-900 text-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 font-bold text-lg tracking-wide hover:text-brand-100 transition group">
                        <div class="w-10 h-10 rounded-xl bg-brand-800 p-1 flex items-center justify-center border border-brand-700 shadow-sm group-hover:scale-105 transition transform">
                            <img src="{{ asset('images/logo-white.png') }}" alt="AAST Divers Academy Logo" class="w-8 h-8 object-contain">
                        </div>
                        <span class="flex flex-col">
                            <span class="text-sm font-extrabold text-white tracking-wide flex items-center gap-1">
                                <span>AAST</span>
                                <span class="text-cyan-400">Divers Academy</span>
                            </span>
                            <span class="text-[10px] font-medium text-cyan-200 hidden sm:inline-block">
                                {{ __('الأكاديمية العربية — معهد الغوص') }}
                            </span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center gap-6">
                    @auth
                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('instructor'))
                            <a href="{{ route('plans.index') }}" class="text-sm font-medium hover:text-cyan-300 transition {{ request()->routeIs('plans.*') ? 'text-cyan-300 border-b-2 border-cyan-300 pb-1' : 'text-slate-200' }}">
                                {{ __('استماراتي وخطط الغوص') }}
                            </a>
                        @endif

                        <a href="{{ route('library.index') }}" class="text-sm font-medium hover:text-cyan-300 transition {{ request()->routeIs('library.*') ? 'text-cyan-300 border-b-2 border-cyan-300 pb-1' : 'text-slate-200' }}">
                            {{ __('مكتبة المراجع والكتب') }}
                        </a>

                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ url('/admin') }}" class="bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-semibold px-3 py-1.5 rounded-md transition shadow">
                                {{ __('لوحة تحكم المشرف') }}
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Language Switcher & User Profile -->
                <div class="flex items-center gap-3">
                    <!-- Bilingual Switcher -->
                    <div class="flex items-center bg-brand-800 rounded-lg p-0.5 text-xs font-medium border border-brand-700">
                        @php
                            $currentPath = request()->path();
                            $cleanPath = preg_replace('/^(ar|en)\/?/', '', $currentPath);
                            $queryString = request()->getQueryString();
                            $suffix = $queryString ? '?' . $queryString : '';
                        @endphp
                        <a href="{{ url('ar/' . $cleanPath . $suffix) }}" 
                           class="px-2.5 py-1 rounded-md transition {{ app()->getLocale() == 'ar' ? 'bg-cyan-500 text-brand-900 font-bold shadow' : 'text-slate-300 hover:text-white' }}">
                            العربية
                        </a>
                        <a href="{{ url('en/' . $cleanPath . $suffix) }}" 
                           class="px-2.5 py-1 rounded-md transition {{ app()->getLocale() == 'en' ? 'bg-cyan-500 text-brand-900 font-bold shadow' : 'text-slate-300 hover:text-white' }}">
                            English
                        </a>
                    </div>

                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-brand-800 transition">
                                <span class="hidden sm:inline-block text-xs font-medium text-slate-200">{{ auth()->user()->name }}</span>
                                <span class="w-8 h-8 rounded-full bg-cyan-700 flex items-center justify-center text-xs font-bold text-white border border-cyan-400">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} mt-2 w-48 bg-white rounded-lg shadow-xl py-1 text-slate-800 border border-slate-100 z-50">
                                <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                                    {{ auth()->user()->email }}
                                    <div class="font-bold text-brand-700 mt-0.5">
                                        {{ auth()->user()->roles->pluck('name')->implode(', ') }}
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-start px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        {{ __('تسجيل الخروج') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-xs bg-cyan-500 text-brand-900 font-bold px-3 py-1.5 rounded-md hover:bg-cyan-400 transition">
                            {{ __('تسجيل الدخول') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Subbar -->
    @auth
        <div class="md:hidden bg-brand-800 border-t border-brand-700 px-4 py-2 flex items-center justify-around text-xs font-medium text-slate-300">
            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('instructor'))
                <a href="{{ route('plans.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('plans.*') ? 'text-cyan-400 font-bold' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('استماراتي') }}</span>
                </a>
            @endif
            <a href="{{ route('library.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('library.*') ? 'text-cyan-400 font-bold' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>{{ __('المكتبة') }}</span>
            </a>
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ url('/admin') }}" class="flex flex-col items-center gap-1 text-amber-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    </svg>
                    <span>{{ __('المشرف') }}</span>
                </a>
            @endif
        </div>
    @endauth

    <!-- Flash Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if (session()->has('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content Slot -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-start">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo-icon.svg') }}" alt="GenCode" class="w-5 h-5 rounded">
                <span class="font-bold text-slate-700">{{ config('app.name', 'GenCode Diving Platform') }}</span>
            </div>

            <div class="text-slate-500 text-center">
                <span>{{ __('جميع الحقوق محفوظة لدى GenCode') }} &copy; {{ date('Y') }}</span>
                <span class="mx-1 text-slate-300">•</span>
                <span class="font-medium">All rights reserved at GenCode</span>
            </div>

            <div>
                <a href="https://gen-code.gamer.gd/?i=1" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-cyan-50 border border-cyan-200 text-cyan-700 hover:bg-cyan-100 hover:text-cyan-800 font-bold transition shadow-sm group">
                    <span>Created by GenCode</span>
                    <svg class="w-3.5 h-3.5 text-cyan-500 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
