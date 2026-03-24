<?php

use App\Http\Controllers\ProfileController;
use App\Support\TeacherJsonStore;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Note: import view is served by the admin controller routes below. Debug helpers removed.

// Admin group (authenticated only)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('schools', App\Http\Controllers\Admin\SchoolController::class);
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::resource('teachers', App\Http\Controllers\Admin\TeacherController::class);
    Route::resource('orders', App\Http\Controllers\Admin\OrderController::class);
    Route::get('orders/{order}/receipt', [App\Http\Controllers\Admin\OrderController::class, 'receipt'])->name('orders.receipt');
    Route::get('orders/search-products', [App\Http\Controllers\Admin\OrderController::class, 'searchProducts'])->name('orders.search-products');
    Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class);
    Route::resource('reports', App\Http\Controllers\Admin\ReportController::class)->only(['index']);
    Route::resource('settings', App\Http\Controllers\Admin\SettingsController::class)->only(['index']);
    Route::put('settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('orders/{order}/mark-as-paid', [App\Http\Controllers\Admin\PaymentController::class, 'markAsPaid'])->name('orders.mark-as-paid');
    Route::get('teachers/import', [App\Http\Controllers\Admin\TeacherImportController::class, 'index'])->name('teachers.import.form');
    Route::post('teachers/import', [App\Http\Controllers\Admin\TeacherImportController::class, 'store'])->name('teachers.import');
});

// Debug/test routes removed. Use the authenticated admin routes to view/import teachers.

Route::get('/dashboard', function () {
    $schools = \App\Models\School::count();
    $teachers = TeacherJsonStore::count();
    $adminUsers = \App\Models\User::where('is_admin', true)->count();

    // Default dashboard values (in case optional models are not present)
    $products = 0;
    $lowStockCount = 0;
    $lowStockProducts = collect();
    $orders = 0;
    $paid = 0;
    $unpaid = 0;
    $recentOrders = collect();

    // Products (optional)
    if (class_exists(\App\Models\Product::class)) {
        $products = \App\Models\Product::count();
        $lowStockProducts = \App\Models\Product::whereColumn('stock', '<=', 'low_stock_threshold')->get();
        $lowStockCount = $lowStockProducts->count();
    }

    // Orders & payments (optional)
    if (class_exists(\App\Models\Order::class)) {
        $orders = \App\Models\Order::count();
        // Assume Order model has 'status' and 'total_amount' columns
        try {
            $paid = (float) \App\Models\Order::where('status', 'paid')->sum('total_amount');
            $unpaid = (float) \App\Models\Order::where('status', 'unpaid')->sum('total_amount');
            $recentOrders = \App\Models\Order::with('teacher.school')->latest()->take(10)->get();
        } catch (\Throwable $e) {
            // If columns differ, keep defaults and avoid breaking the page
            $paid = 0;
            $unpaid = 0;
            $recentOrders = collect();
        }
    }

    return view('dashboard', compact('schools', 'teachers', 'adminUsers', 'products', 'lowStockCount', 'lowStockProducts', 'orders', 'paid', 'unpaid', 'recentOrders'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
