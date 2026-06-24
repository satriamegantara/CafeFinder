<?php

use App\Http\Controllers\Public\CafeController as PublicCafeController;
use App\Http\Controllers\Public\ReviewController as PublicReviewController;
use App\Http\Controllers\Admin\CafeController as AdminCafeController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CafeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CafeGalleryController;

use App\Http\Controllers\Public\FavoriteController;
use App\Http\Controllers\Public\ChatbotController;
use App\Http\Controllers\Public\ProfileController;

// Public Routes
Route::get('/', [PublicCafeController::class, 'home'])->name('home');
Route::post('/api/chatbot', [ChatbotController::class, 'message'])->name('chatbot.message');

// Wizard rekomendasi (butuh session web untuk deteksi user login)
Route::get('/api/cafes/recommendations', [\App\Http\Controllers\Api\CafeApiController::class, 'recommendations']);

Route::get('/debug-cafes', function () {
    $count = \App\Models\Cafe::where('status', 'active')->count();
    $all = \App\Models\Cafe::count();

    // Test the API directly
    try {
        $req = request()->merge(['limit' => 5, 'city' => 'Purwokerto', 'budget' => '$$', 'suasana' => 'Aesthetic']);
        $resp = app(\App\Http\Controllers\Api\CafeApiController::class)->recommendations($req);
        $apiContent = json_decode($resp->getContent(), true);
        return [
            'active_cafes' => $count,
            'total_cafes' => $all,
            'api_response' => $apiContent
        ];
    } catch (\Exception $e) {
        return ['error' => $e->getMessage(), 'line' => $e->getLine(), 'file' => $e->getFile()];
    }
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/cafes', [PublicCafeController::class, 'index'])->name('cafes.index');
    Route::get('/cafes/{id}', [PublicCafeController::class, 'show'])->name('cafes.show');
    Route::post('/cafes/{cafe}/reviews', [PublicReviewController::class, 'store'])->name('reviews.store');
    Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/cafes/{cafe}/favorite', [FavoriteController::class, 'toggle'])->name('cafes.favorite');

    // AJX Recommendation Route (Memungkinkan baca Session)
    Route::get('/api/cafes/recommendations', [\App\Http\Controllers\Api\CafeApiController::class, 'recommendations']);

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');

    Route::get('/cafes/trashed', [AdminCafeController::class, 'index'])->name('admin.cafes.trashed');
    Route::post('/cafes/{id}/restore', [AdminCafeController::class, 'restore'])->name('admin.cafes.restore');
    Route::delete('/cafes/{id}/force-delete', [AdminCafeController::class, 'forceDelete'])->name('admin.cafes.force-delete');

    Route::resource('/cafes', AdminCafeController::class)->names([
        'index' => 'admin.cafes.index',
        'create' => 'admin.cafes.create',
        'store' => 'admin.cafes.store',
        'show' => 'admin.cafes.show',
        'edit' => 'admin.cafes.edit',
        'update' => 'admin.cafes.update',
        'destroy' => 'admin.cafes.destroy',
    ])->withTrashed(['show']);

    // Menu Management Routes
    Route::post('/cafes/{cafe}/menus', [\App\Http\Controllers\Admin\MenuItemController::class, 'store'])->name('admin.menus.store');
    Route::put('/cafes/{cafe}/menus/{menuItem}', [\App\Http\Controllers\Admin\MenuItemController::class, 'update'])->name('admin.menus.update');
    Route::delete('/cafes/{cafe}/menus/{menuItem}', [\App\Http\Controllers\Admin\MenuItemController::class, 'destroy'])->name('admin.menus.destroy');
    Route::delete('/cafes/menus/{menuItem}/images/{image}', [\App\Http\Controllers\Admin\MenuItemController::class, 'destroyImage'])->name('admin.menus.images.destroy');
    // Gallery management
    Route::post('/cafes/{cafe}/gallery', [CafeGalleryController::class, 'store'])->name('admin.gallery.store');
    Route::post('/cafes/{cafe}/gallery/order', [CafeGalleryController::class, 'updateOrder'])->name('admin.gallery.order');
    Route::post('/cafes/{cafe}/gallery/{gallery}/up', [CafeGalleryController::class, 'moveUp'])->name('admin.gallery.up');
    Route::post('/cafes/{cafe}/gallery/{gallery}/down', [CafeGalleryController::class, 'moveDown'])->name('admin.gallery.down');
    Route::delete('/cafes/{cafe}/gallery/{gallery}', [CafeGalleryController::class, 'destroy'])->name('admin.gallery.destroy');

    // Menu Management Routes
    Route::post('/cafes/{cafe}/menus', [\App\Http\Controllers\Admin\MenuItemController::class, 'store'])->name('admin.menus.store');
    Route::put('/cafes/{cafe}/menus/{menuItem}', [\App\Http\Controllers\Admin\MenuItemController::class, 'update'])->name('admin.menus.update');
    Route::delete('/cafes/{cafe}/menus/{menuItem}', [\App\Http\Controllers\Admin\MenuItemController::class, 'destroy'])->name('admin.menus.destroy');
    Route::delete('/cafes/menus/{menuItem}/images/{image}', [\App\Http\Controllers\Admin\MenuItemController::class, 'destroyImage'])->name('admin.menus.images.destroy');

    Route::resource('/reviews', AdminReviewController::class)->parameters(['reviews' => 'review'])->names([
        'index' => 'admin.reviews.index',
        'create' => 'admin.reviews.create',
        'store' => 'admin.reviews.store',
        'show' => 'admin.reviews.show',
        'edit' => 'admin.reviews.edit',
        'update' => 'admin.reviews.update',
        'destroy' => 'admin.reviews.destroy',
    ]);

    Route::resource('/users', AdminUserController::class)->parameters(['users' => 'user'])->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);
});