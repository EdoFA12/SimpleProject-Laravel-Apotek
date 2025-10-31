
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to medicines index
Route::get('/', function () {
    return redirect()->route('medicines.index');
});

// Category Routes
Route::resource('categories', CategoryController::class);

// Medicine Routes
Route::resource('medicines', MedicineController::class);

// Transaction Routes
Route::resource('transactions', TransactionController::class)->except(['edit', 'update', 'show']);

// Optional: API routes for dynamic data
Route::prefix('api')->group(function () {
    // Get medicine details for transaction form
    Route::get('medicines/{medicine}', function (App\Models\Medicine $medicine) {
        return response()->json([
            'price' => $medicine->price,
            'stock' => $medicine->stock
        ]);
    });
});

// Dashboard route (if you want to add it later)
Route::get('/dashboard', function () {
    $totalMedicines = App\Models\Medicine::count();
    $totalCategories = App\Models\Category::count();
    $totalTransactions = App\Models\Transaction::count();
    $lowStock = App\Models\Medicine::where('stock', '<', 10)->get();
    
    return view('dashboard', compact(
        'totalMedicines',
        'totalCategories',
        'totalTransactions',
        'lowStock'
    ));
})->name('dashboard');