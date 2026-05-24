<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Admin\DocumentController     as AdminDocumentController;
use App\Http\Controllers\Admin\DashboardController    as AdminDashboardController;
use App\Http\Controllers\Admin\CollectionController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\EbookController        as AdminEbookController;
use App\Http\Controllers\Admin\EbookCategoryController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\LoanController         as AdminLoanController;
use App\Http\Controllers\Ebook\EbookController;
use App\Http\Controllers\Ebook\LoanController;
use App\Http\Controllers\Ebook\ReaderController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\UserSettingsController;

/**
 * ========================================
 * PUBLIC ROUTES (Tanpa Auth)
 * ========================================
 */

// Landing page dengan search & filter
Route::get('/', [HomeController::class, 'index'])->name('home');

// ── E-Library (Public) ─────────────────────────────────────────────
Route::prefix('ebooks')->name('ebooks.')->group(function () {
    Route::get('/',              [EbookController::class, 'index'])->name('index');
    Route::get('/{slug}',        [EbookController::class, 'show'])->name('show');
});

// Alias backward-compat untuk menu/data lama yang masih pakai 'ebook'
Route::get('/ebook', fn() => redirect()->route('ebooks.index'))->name('ebook');
// Alias backward-compat untuk URL repositori
Route::get('/repositories', fn() => redirect()->route('home'))->name('repositories');

Route::middleware('auth')->prefix('ebooks')->name('ebooks.')->group(function () {
    Route::post('/{ebook}/favorite', [EbookController::class, 'toggleFavorite'])->name('favorite');
    Route::get('/user/favorites',    [EbookController::class, 'favorites'])->name('favorites');

    // Loans
    Route::post('/{ebook}/borrow',   [LoanController::class, 'borrow'])->name('borrow');
    Route::post('/loans/{loan}/return', [LoanController::class, 'returnLoan'])->name('return');
    Route::get('/user/loans',        [LoanController::class, 'index'])->name('loans');

    // Reader
    Route::get('/{slug}/read',       [ReaderController::class, 'show'])->name('reader');
    Route::get('/{slug}/pdf',        [ReaderController::class, 'servePdf'])->name('pdf');
    Route::post('/{ebook}/progress', [ReaderController::class, 'saveProgress'])->name('progress');
});

// About page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Detail dokumen (public, tapi harus published)
Route::get('/document/{slug}', [DocumentController::class, 'show'])->name('documents.show');

/**
 * ========================================
 * AUTHENTICATION ROUTES (dengan Rate Limiting)
 * ========================================
 */

Route::middleware('guest')->group(function () {
    // Rate limiting: 5 attempts per minute untuk login
    Route::get('/login', 'App\Http\Controllers\LoginController@showLoginForm')
        ->name('login')
        ->middleware('throttle:5,1');
    
    Route::post('/login', 'App\Http\Controllers\LoginController@login')
        ->middleware('throttle:5,1');
});

// Logout
Route::post('/logout', 'App\Http\Controllers\LoginController@logout')
    ->middleware('auth')
    ->name('logout');

/**
 * ========================================
 * PROTECTED ROUTES (Authenticated Users)
 * ========================================
 */

Route::middleware('auth')->group(function () {
    // Download dokumen (dengan IDOR protection)
    Route::get('/document/{uuid}/download', [DocumentController::class, 'download'])
        ->name('documents.download')
        ->middleware('throttle:60,1'); // Rate limit: 60 downloads per minute

    /**
     * User Profile & Settings Routes
     */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [UserProfileController::class, 'show'])->name('show');
        Route::put('/', [UserProfileController::class, 'update'])->name('update');
        Route::post('/upload-avatar', [UserProfileController::class, 'storeAvatar'])->name('upload-avatar');
        Route::get('/activities', [UserProfileController::class, 'activities'])->name('activities');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/security', [UserSettingsController::class, 'security'])->name('security');
        Route::get('/change-password', [UserSettingsController::class, 'showChangePassword'])->name('change-password');
        Route::put('/change-password', [UserSettingsController::class, 'updatePassword'])->name('update-password');
        Route::get('/two-factor', [UserSettingsController::class, 'twoFactorSettings'])->name('two-factor');
        Route::put('/two-factor/enable', [UserSettingsController::class, 'enableTwoFactor'])->name('enable-2fa');
        Route::put('/two-factor/confirm', [UserSettingsController::class, 'confirmTwoFactor'])->name('confirm-2fa');
        Route::put('/two-factor/disable', [UserSettingsController::class, 'disableTwoFactor'])->name('disable-2fa');
        Route::get('/privacy', [UserSettingsController::class, 'privacy'])->name('privacy');
        Route::put('/privacy', [UserSettingsController::class, 'updatePrivacy'])->name('update-privacy');
    });

    /**
     * Admin & Lecturer Dashboard Routes
     * Middleware: auth, role:admin,lecturer
     */
    Route::middleware('role:admin,lecturer')->group(function () {
        // Document management
        Route::prefix('admin/documents')->name('admin.documents.')->group(function () {
            Route::get('/', [AdminDocumentController::class, 'index'])->name('index');
            Route::get('/create', [AdminDocumentController::class, 'create'])->name('create');
            Route::post('/', [AdminDocumentController::class, 'store'])->name('store');
            Route::get('/{document}/edit', [AdminDocumentController::class, 'edit'])->name('edit');
            Route::get('/{document}', [AdminDocumentController::class, 'show'])->name('show');
            Route::put('/{document}', [AdminDocumentController::class, 'update'])->name('update');
            Route::delete('/{document}', [AdminDocumentController::class, 'destroy'])->name('destroy');
        });

        // Admin dashboard
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // ── E-Book Management ─────────────────────────────────
        Route::resource('admin/ebooks', AdminEbookController::class, [
            'names' => 'admin.ebooks', 'parameters' => ['ebook' => 'ebook'],
        ]);
        Route::post('admin/ebooks/{ebook}/toggle', [AdminEbookController::class, 'toggleActive'])
            ->name('admin.ebooks.toggle');

        // ── E-Book Categories ─────────────────────────────────
        Route::resource('admin/ebook-categories', EbookCategoryController::class, [
            'names' => 'admin.ebook-categories', 'parameters' => ['ebook_category' => 'ebookCategory'],
        ]);

        // ── Document Approval ─────────────────────────────────
        Route::prefix('admin/approvals')->name('admin.approvals.')->group(function () {
            Route::get('/',                                  [ApprovalController::class, 'index'])->name('index');
            Route::get('/{document}',                        [ApprovalController::class, 'show'])->name('show');
            Route::post('/{document}/approve',               [ApprovalController::class, 'approve'])->name('approve');
            Route::post('/{document}/reject',                [ApprovalController::class, 'reject'])->name('reject');
            Route::post('/bulk-approve',                     [ApprovalController::class, 'bulkApprove'])->name('bulk-approve');
        });

        // ── Loan Management ───────────────────────────────────
        Route::prefix('admin/loans')->name('admin.loans.')->group(function () {
            Route::get('/',                                  [AdminLoanController::class, 'index'])->name('index');
            Route::post('/{loan}/return',                    [AdminLoanController::class, 'returnLoan'])->name('return');
            Route::post('/{loan}/extend',                    [AdminLoanController::class, 'extendLoan'])->name('extend');
        });

        // Collections management (admin only)
        Route::resource('admin/collections', CollectionController::class, [
            'names' => 'admin.collections',
            'parameters' => ['collection' => 'collection']
        ])->middleware('role:admin');

        // Subjects management (admin only)
        Route::resource('admin/subjects', SubjectController::class, [
            'names' => 'admin.subjects',
            'parameters' => ['subject' => 'subject']
        ])->middleware('role:admin');

        // Access logs viewer (hanya untuk admin)
        Route::middleware('role:admin')->group(function () {
            Route::get('/admin/access-logs', 'App\Http\Controllers\Admin\AccessLogController@index')
                ->name('admin.access-logs.index');
            
            Route::get('/admin/users', 'App\Http\Controllers\Admin\UserController@index')
                ->name('admin.users.index');
            
            Route::get('/admin/users/{user}', 'App\Http\Controllers\Admin\UserController@show')
                ->name('admin.users.show');
            
            Route::get('/admin/users/create', 'App\Http\Controllers\Admin\UserController@create')
                ->name('admin.users.create');
            
            Route::post('/admin/users', 'App\Http\Controllers\Admin\UserController@store')
                ->name('admin.users.store');
            
            Route::put('/admin/users/{user}/role', 'App\Http\Controllers\Admin\UserController@updateRole')
                ->name('admin.users.update-role');
            
            // Menu management - with explicit parameter binding
            Route::post('admin/menus', 'App\Http\Controllers\Admin\MenuController@store')->name('admin.menus.store');
            Route::get('admin/menus', 'App\Http\Controllers\Admin\MenuController@index')->name('admin.menus.index');
            Route::get('admin/menus/create', 'App\Http\Controllers\Admin\MenuController@create')->name('admin.menus.create');
            Route::get('admin/menus/{menu}', 'App\Http\Controllers\Admin\MenuController@show')->name('admin.menus.show');
            Route::get('admin/menus/{menu}/edit', 'App\Http\Controllers\Admin\MenuController@edit')->name('admin.menus.edit');
            Route::put('admin/menus/{menu}', 'App\Http\Controllers\Admin\MenuController@update')->name('admin.menus.update');
            Route::delete('admin/menus/{menu}', 'App\Http\Controllers\Admin\MenuController@destroy')->name('admin.menus.destroy');
        });
    });
});

/**
 * ========================================
 * 2FA ROUTES (Two Factor Authentication)
 * ========================================
 */

Route::middleware('auth')->group(function () {
    Route::get('/2fa/verify', 'App\Http\Controllers\TwoFactorController@show')->name('two-factor.show');
    Route::post('/2fa/verify', 'App\Http\Controllers\TwoFactorController@verify')->name('two-factor.verify');
    Route::post('/2fa/enable', 'App\Http\Controllers\TwoFactorController@enable')->name('two-factor.enable');
    Route::post('/2fa/disable', 'App\Http\Controllers\TwoFactorController@disable')->name('two-factor.disable');
});
