<?php

use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ComparisonController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::group(['middleware' => 'auth'], function () {

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('home', [HomeController::class, 'home'])->name('home');

    // Product Management Routes
    Route::get('products/search', [ProductController::class, 'search'])->name('products.search');
    Route::delete('products/{product}/images/{image}', [ProductController::class, 'deleteImage'])->name('products.images.destroy');
    Route::post('products/{product}/images', [ProductController::class, 'uploadImage'])->name('products.images.store');
    Route::patch('products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('products.images.primary');
    Route::patch('products/{product}/images/{image}/reorder', [ProductController::class, 'reorderImage'])->name('products.images.reorder');
    Route::get('categories/{category}/subcategories', [ProductController::class, 'getSubcategories'])->name('categories.subcategories');
Route::resource('products', ProductController::class);

// Settings routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
});
    
    // User Management Routes (Admin Only)
    Route::resource('user-management', UserManagementController::class)->middleware('admin');
    
    // Category Management Routes (Admin Only)
    Route::resource('categories', CategoryController::class)->middleware('admin');
    
    // Vendor Management Routes (Admin Only)
    Route::resource('vendors', VendorController::class)->middleware('admin');
    
               // Purchase Management Routes (Admin Only)
           Route::resource('purchases', PurchaseController::class)->middleware('admin');
           Route::post('purchases/{purchase}/mark-received', [PurchaseController::class, 'markAsReceived'])->name('purchases.mark-received')->middleware('admin');
           Route::post('purchases/{purchase}/mark-pending', [PurchaseController::class, 'markAsPending'])->name('purchases.mark-pending')->middleware('admin');
           Route::get('purchases/product/{product}/recent', [PurchaseController::class, 'getRecentPurchases'])->name('purchases.recent')->middleware('admin');
    
    // Order Management Routes
    Route::resource('orders', OrderController::class);
    
    // Reports Routes
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
    Route::get('reports/orders', [ReportController::class, 'orders'])->name('reports.orders');
    Route::get('reports/vendors', [ReportController::class, 'vendors'])->name('reports.vendors');
    Route::get('reports/dashboard', [ReportController::class, 'dashboard'])->name('reports.dashboard');
    
    // Comparison Routes
    Route::resource('comparison', ComparisonController::class);
    Route::delete('comparison/{comparison}/images/{image}', [ComparisonController::class, 'deleteImage'])->name('comparison.images.destroy');
    Route::post('comparison/{comparison}/reorder', [ComparisonController::class, 'reorderImages'])->name('comparison.reorder');
    
    // Help Routes
    Route::post('help/send', [HelpController::class, 'sendHelpRequest'])->name('help.send');

	Route::get('billing', function () {
		return view('billing');
	})->name('billing');

	Route::get('profile', function () {
		return view('profile');
	})->name('profile');

	Route::get('rtl', function () {
		return view('rtl');
	})->name('rtl');



	Route::get('tables', function () {
		return view('tables');
	})->name('tables');

    Route::get('virtual-reality', function () {
		return view('virtual-reality');
	})->name('virtual-reality');

    Route::get('static-sign-in', function () {
		return view('static-sign-in');
	})->name('sign-in');

    Route::get('static-sign-up', function () {
		return view('static-sign-up');
	})->name('sign-up');

    Route::get('/logout', [SessionsController::class, 'destroy']);
	Route::get('/user-profile', [InfoUserController::class, 'create']);
	Route::post('/user-profile', [InfoUserController::class, 'store']);
    // Route::get('/login', function () {
	// 	return view('dashboard');
	// })->name('sign-up');
});



Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [RegisterController::class, 'create']);
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [SessionsController::class, 'create']);
    Route::post('/session', [SessionsController::class, 'store']);
	Route::get('/login/forgot-password', [ResetController::class, 'create']);
	Route::post('/forgot-password', [ResetController::class, 'sendEmail']);
	Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])->name('password.reset');
	Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');

});

Route::get('/login', function () {
    return view('session/login-session');
})->name('login');