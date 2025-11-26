<?php

use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
})->name('home');

Route::get('/dashboard', function () {
    // Obtener estadísticas para el dashboard
    $totalProducts = \App\Models\Product::count();
    $lowStockProducts = \App\Models\Product::where('ammount', '<', 6)->where('ammount', '>', 0)->count();
    $outOfStockProducts = \App\Models\Product::where('ammount', 0)->count();
    $totalValue = '$' . number_format(\App\Models\Product::sum('price'), 2);

    return view('dashboard', compact(
        'totalProducts',
        'lowStockProducts', 
        'outOfStockProducts', 
        'totalValue'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // 📦 Productos
    Route::resource('products', ProductController::class);
    Route::get('products/pdf/{id}', [ProductController::class, 'generatePDF'])->name('products.pdf');

    // 🔄 Movements
    Route::resource('movements', MovementController::class);
    Route::get('movements/pdf/{id}', [MovementController::class, 'generatePDF'])->name('movements.pdf');

    // 📊 Reportes
    // Para reportes generales
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportGeneralPDF'])->name('reports.exportPdf');

// Para productos individuales (si lo necesitas)
Route::get('/reports/pdf/{id}', [ReportController::class, 'generatePDF'])->name('reports.pdf');
    // 👤 Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
