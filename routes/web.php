<?php

use App\Http\Controllers\Admin\TemplatePdfViewerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookReaderController;
use App\Http\Controllers\PlanPdfController;
use App\Livewire\Diver\BooksLibrary;
use App\Livewire\Instructor\MyPlans;
use App\Livewire\Instructor\PlanEditor;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes with Bilingual AR/EN Support
|--------------------------------------------------------------------------
*/

$defineRoutes = function ($locale = null) {
    // Home Page with Hero Section
    Route::get('/', function () use ($locale) {
        return view('home', ['locale' => $locale]);
    })->name('home' . ($locale ? '.' . $locale : ''));

    // Authentication
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login' . ($locale ? '.' . $locale : ''));
    Route::post('/login', [AuthController::class, 'login'])->name('login.post' . ($locale ? '.' . $locale : ''));
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout' . ($locale ? '.' . $locale : ''));

    // Instructor & Admin Forms / Plans Route Group
    // HARD REQUIREMENT: Divers and Training Divers are completely blocked (403) from all form routes.
    Route::middleware(['auth', 'role:admin|instructor'])->group(function () use ($locale) {
        Route::get('/plans', MyPlans::class)->name('plans.index' . ($locale ? '.' . $locale : ''));
        Route::get('/plans/create', PlanEditor::class)->name('plans.create' . ($locale ? '.' . $locale : ''));
        Route::get('/plans/{id}/edit', PlanEditor::class)->name('plans.edit' . ($locale ? '.' . $locale : ''));
        Route::get('/plans/{divePlan}/export', [PlanPdfController::class, 'export'])->name('plans.export' . ($locale ? '.' . $locale : ''));
        Route::get('/plans/{divePlan}/signed-download', [PlanPdfController::class, 'signedDownload'])->name('plans.signed_download' . ($locale ? '.' . $locale : ''));
    });

    // Books Library for Divers & Training Divers
    Route::middleware(['auth'])->group(function () use ($locale) {
        Route::get('/library', BooksLibrary::class)->name('library.index' . ($locale ? '.' . $locale : ''));
        Route::get('/library/{book}/stream', [BookReaderController::class, 'stream'])->name('library.stream' . ($locale ? '.' . $locale : ''));
        Route::get('/library/{book}/download', [BookReaderController::class, 'download'])->name('library.download' . ($locale ? '.' . $locale : ''));
    });
};

// 1. English routes: /en/...
Route::group([
    'prefix' => 'en',
    'middleware' => [
        function ($request, $next) {
            App::setLocale('en');
            LaravelLocalization::setLocale('en');
            session(['locale' => 'en']);
            return $next($request);
        }
    ],
], function () use ($defineRoutes) {
    $defineRoutes('en');
});

// 2. Arabic routes: /ar/...
Route::group([
    'prefix' => 'ar',
    'middleware' => [
        function ($request, $next) {
            App::setLocale('ar');
            LaravelLocalization::setLocale('ar');
            session(['locale' => 'ar']);
            return $next($request);
        }
    ],
], function () use ($defineRoutes) {
    $defineRoutes('ar');
});

// 3. Default routes without prefix (e.g. /plans, /library, /)
Route::group([
    'middleware' => [
        function ($request, $next) {
            $locale = session('locale', 'ar');
            App::setLocale($locale);
            LaravelLocalization::setLocale($locale);
            return $next($request);
        }
    ],
], function () use ($defineRoutes) {
    $defineRoutes(null);
});

// Admin Visual Template PDF Stream for Coordinate Inspector
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/templates/{template}/pdf-file', [TemplatePdfViewerController::class, 'streamPdf'])->name('admin.templates.pdf_file');
});

// Redirect any direct /admin/login request to the unified login page
Route::get('/admin/login', function () {
    return redirect()->route('login');
});
