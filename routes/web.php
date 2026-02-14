<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UnitKerjaController;
use App\Http\Controllers\LembagaKalibrasiController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\UserController;

// Login routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('username', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ]);
})->name('login.attempt');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// Routes setelah login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource routes
    Route::resource('barang', BarangController::class);
    Route::patch('barang/{barang}/toggle-status', [BarangController::class, 'toggleStatus'])->name('barang.toggleStatus');

    // Unit Kerja Pemilik
    Route::resource('unit', UnitKerjaController::class);
    Route::patch('unit/{unit}/toggle-status', [UnitKerjaController::class, 'toggleStatus'])->name('unit.toggleStatus');

    // Lembaga Kalibrasi
    Route::resource('lembaga', LembagaKalibrasiController::class);
    Route::patch('lembaga/{lembaga}/toggle-status', [LembagaKalibrasiController::class, 'toggleStatus'])->name('lembaga.toggleStatus');

    // Monitoring
    Route::prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/', [MonitoringController::class, 'index'])->name('index');
        Route::post('/', [MonitoringController::class, 'store'])->name('store');
        Route::put('/{id_mon}', [MonitoringController::class, 'update'])->name('update');
        Route::delete('/{id_mon}', [MonitoringController::class, 'destroy'])->name('destroy');

        // AJAX cari barang by tag_number / serial_number
        Route::get('/cari-barang', [MonitoringController::class, 'cariBarang'])->name('cari-barang');
    });

    
    // User Management (hanya untuk admin)
    Route::resource('users', UserController::class);
    Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');

});

// default / langsung redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Export data monitoring ke Excel
Route::get('/monitoring/export-excel', [MonitoringController::class, 'exportExcel'])->name('monitoring.export.excel');