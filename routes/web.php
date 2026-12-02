<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Website Routes (with lightweight visitor tracking)
Route::middleware('track.visit')->group(function () {
    Route::get('/', [PublicController::class, 'home'])->name('home');
    Route::get('/about', [PublicController::class, 'about'])->name('about');
    Route::get('/services', [PublicController::class, 'services'])->name('services');
    Route::get('/products', [PublicController::class, 'products'])->name('products');
    Route::get('/partners', [PublicController::class, 'partners'])->name('partners');
    Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
});
Route::post('/contact', [PublicController::class, 'submitContact'])->name('contact.submit');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');

// Legacy URL redirects for backward compatibility
Route::redirect('/index.php', '/');
Route::redirect('/about.php', '/about');
Route::redirect('/services.php', '/services');
Route::redirect('/products.php', '/products');
Route::redirect('/partners.php', '/partners');
Route::redirect('/contact.php', '/contact');
Route::redirect('/admin.php', '/admin/login');
Route::redirect('/login.php', '/admin/login');

// Public JSON API Routes
Route::prefix('api')->group(function () {
    Route::get('/company', [CatalogController::class, 'company']);
    Route::get('/products/{id?}', [CatalogController::class, 'products']);
    Route::get('/services/{id?}', [CatalogController::class, 'services']);
    Route::get('/partners/{id?}', [CatalogController::class, 'partners']);
    Route::post('/inquiries', [CatalogController::class, 'storeInquiry']);
});

// Admin Portal Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.overview'));
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/overview', [DashboardController::class, 'overview'])->name('overview');
        Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.analytics')->name('dashboard');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->middleware('permission:analytics.google|dashboard.analytics|seo.manage')->name('analytics.index');
        Route::put('/analytics/config', [AnalyticsController::class, 'updateConfig'])->middleware('permission:analytics.google|seo.manage')->name('analytics.config');
        Route::delete('/analytics/clear', [AnalyticsController::class, 'clearTraffic'])->middleware('permission:analytics.google')->name('analytics.clear');

        // Products
        Route::get('/products', [ProductController::class, 'index'])->middleware('permission:products.view')->name('products.index');
        Route::post('/products', [ProductController::class, 'store'])->middleware('permission:products.create')->name('products.store');
        Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('permission:products.edit')->name('products.update');
        Route::patch('/products/{product}/toggle', [ProductController::class, 'toggle'])->middleware('permission:products.edit')->name('products.toggle');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('permission:products.delete')->name('products.destroy');

        // Services
        Route::get('/services', [ServiceController::class, 'index'])->middleware('permission:services.manage')->name('services.index');
        Route::post('/services', [ServiceController::class, 'store'])->middleware('permission:services.manage')->name('services.store');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->middleware('permission:services.manage')->name('services.update');
        Route::patch('/services/{service}/toggle', [ServiceController::class, 'toggle'])->middleware('permission:services.manage')->name('services.toggle');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->middleware('permission:services.manage')->name('services.destroy');

        // Partners
        Route::get('/partners', [PartnerController::class, 'index'])->middleware('permission:partners.view')->name('partners.index');
        Route::post('/partners', [PartnerController::class, 'store'])->middleware('permission:partners.manage')->name('partners.store');
        Route::put('/partners/{partner}', [PartnerController::class, 'update'])->middleware('permission:partners.manage')->name('partners.update');
        Route::patch('/partners/{partner}/toggle', [PartnerController::class, 'toggle'])->middleware('permission:partners.manage')->name('partners.toggle');
        Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->middleware('permission:partners.manage')->name('partners.destroy');

        // Inquiries
        Route::get('/inquiries', [InquiryController::class, 'index'])->middleware('permission:inquiries.view')->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->middleware('permission:inquiries.update')->name('inquiries.status');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->middleware('permission:inquiries.delete')->name('inquiries.destroy');

        // Wholesale Orders
        Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:orders.view')->name('orders.index');
        Route::post('/orders', [OrderController::class, 'store'])->middleware('permission:orders.create')->name('orders.store');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->middleware('permission:orders.update_status')->name('orders.status');

        // Settings & Org Structure
        Route::get('/settings', [SettingsController::class, 'index'])->middleware('permission:settings.company')->name('settings.index');
        Route::put('/settings/company', [SettingsController::class, 'updateCompany'])->middleware('permission:settings.company')->name('settings.company');
        Route::post('/settings/structure', [SettingsController::class, 'storeStructure'])->middleware('permission:settings.company')->name('settings.structure.store');
        Route::delete('/settings/structure/{structure}', [SettingsController::class, 'destroyStructure'])->middleware('permission:settings.company')->name('settings.structure.destroy');
        Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');

        // Public Page Content, Hero Slides & SEO
        Route::get('/content', [ContentController::class, 'index'])->middleware('permission:content.manage|seo.manage')->name('content.index');
        Route::put('/content/copy', [ContentController::class, 'updateContent'])->middleware('permission:content.manage')->name('content.update');
        Route::post('/content/media', [ContentController::class, 'updateSlidesAndLogo'])->middleware('permission:content.manage')->name('content.slides');
        Route::put('/content/seo', [ContentController::class, 'updateSeo'])->middleware('permission:seo.manage')->name('content.seo');

        // System Administration: Users, Roles & Permissions (ICT-Portal RBAC)
        Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view')->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create')->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.edit')->name('users.update');
        Route::patch('/users/{user}/password', [UserController::class, 'resetPassword'])->middleware('permission:users.edit')->name('users.password');
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])->middleware('permission:users.edit')->name('users.toggle');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete')->name('users.destroy');

        Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view')->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles.manage')->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles.manage')->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles.manage')->name('roles.destroy');

        Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:permissions.view')->name('permissions.index');
    });
});
