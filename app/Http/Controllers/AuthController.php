<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'هذا الحساب معلق حالياً. يرجى مراجعة إدارة العمليات.']);
            }

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function redirectBasedOnRole($user): RedirectResponse
    {
        $locale = $user->preferred_locale ?? session('locale', 'ar');
        session(['locale' => $locale]);
        app()->setLocale($locale);

        $intended = session()->get('url.intended');

        // 1. Level: Admin -> Filament Admin Panel (/admin)
        if ($user->hasRole('admin')) {
            return redirect()->intended('/admin');
        }

        // 2. Level: Instructor -> Plans & Dive Operations Area (/plans)
        if ($user->hasRole('instructor')) {
            if ($intended && str_contains($intended, '/admin')) {
                session()->forget('url.intended');
            }
            return redirect()->intended(route('plans.index', ['locale' => $locale]));
        }

        // 3. Level: Diver & Training Diver -> Digital Library Area (/library)
        // Hard requirement: Strictly zero access to forms or admin area
        if ($intended && (str_contains($intended, '/admin') || str_contains($intended, '/plans'))) {
            session()->forget('url.intended');
        }
        return redirect()->intended(route('library.index', ['locale' => $locale]));
    }
}
