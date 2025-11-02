<?php

use App\Http\Controllers\VisitorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BadgePrintController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - RefrigAir Expo 2026
|--------------------------------------------------------------------------
*/

// Page d'accueil - Redirect vers inscription
Route::get('/', function () {
    return redirect()->route('visitors.create');
});

// ===== ROUTES PUBLIQUES - VISITEURS =====
Route::prefix('visiteurs')->name('visitors.')->group(function () {
    // Inscription visiteur
    Route::get('/inscription', [VisitorController::class, 'create'])->name('create');
    Route::post('/inscription', [VisitorController::class, 'store'])->name('store');
    Route::get('/succes', [VisitorController::class, 'success'])->name('success');
    
    // Scanner QR (public pour la borne)
    Route::get('/scanner', [VisitorController::class, 'scanner'])->name('scanner');
});

// Vérification QR code (API endpoint - public pour la borne)
Route::post('/verifier-qr', [VisitorController::class, 'verify'])->name('visitors.verify');

// ===== BORNE KIOSK (Public) =====
Route::get('/kiosk', function () {
    return view('kiosk.scanner');
})->name('kiosk.scanner');

// ===== BADGE PRINTING (Public pour la borne) =====
Route::prefix('badge')->name('badges.')->group(function () {
    // Print badge - API endpoint pour la borne
    Route::post('/imprimer', [BadgePrintController::class, 'print'])->name('print');
    
    // Test printer (peut être protégé si besoin)
    Route::get('/test', [BadgePrintController::class, 'testPrint'])->name('test');
});

// ===== ROUTES PROTÉGÉES - ADMIN =====
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Admin
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/visiteur/{visitor}', [DashboardController::class, 'show'])->name('show');
        
        // Exports
        Route::get('/export/csv', [DashboardController::class, 'exportCsv'])->name('export.csv');
        Route::get('/export/pdf', [DashboardController::class, 'exportPdf'])->name('export.pdf');
    });
    
    // Badge management (Admin only)
    Route::prefix('badge')->name('badges.')->group(function () {
        // Preview badge
        Route::get('/apercu/{visitor}', [BadgePrintController::class, 'preview'])->name('preview');
        
        // Download badge PDF
        Route::get('/telecharger/{visitor}', [BadgePrintController::class, 'downloadPdf'])->name('download');
    });
});

// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';