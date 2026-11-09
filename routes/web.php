<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RencanaKegiatanController;
use App\Http\Controllers\MonitoringKegiatanController;
use App\Http\Controllers\LaporanKegiatanController;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\KabupatenController;
use App\Http\Controllers\MonitoringRapatController;
use App\Http\Controllers\LaporanRapatController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth/login');
});


// Monitoring Kegiatan (Realisasi Phase) - TANPA middleware auth
Route::get('/monitoring/kegiatan', [MonitoringKegiatanController::class, 'index'])->name('monitoring.kegiatan');
Route::post('/monitoring/kegiatan', [MonitoringKegiatanController::class, 'store'])->name('monitoring.kegiatan.store');
Route::get('/monitoring/kegiatan/{kegiatan}/data', [MonitoringKegiatanController::class, 'getData'])->name('monitoring.kegiatan.data');
Route::get('/monitoring/kegiatan/{kegiatan}/photos', [MonitoringKegiatanController::class, 'getPhotos'])->name('monitoring.kegiatan.photos');
Route::patch('/monitoring/kegiatan/{kegiatan}/mark-as-realized', [MonitoringKegiatanController::class, 'markAsRealized'])->name('monitoring.kegiatan.markAsRealized');
Route::post('/monitoring/kegiatan/{kegiatan}/upload-photo', [MonitoringKegiatanController::class, 'uploadPhoto'])->name('monitoring.kegiatan.uploadPhoto');
Route::delete('/monitoring/kegiatan/{kegiatan}/photo/{photo}', [MonitoringKegiatanController::class, 'deletePhoto'])->name('monitoring.kegiatan.deletePhoto');
Route::get('/monitoring/kegiatan/{kegiatan}/edit', [MonitoringKegiatanController::class, 'edit'])->name('monitoring.kegiatan.edit');
Route::put('/monitoring/kegiatan/{kegiatan}', [MonitoringKegiatanController::class, 'update'])->name('monitoring.kegiatan.update');
Route::delete('/monitoring/kegiatan/{kegiatan}', [MonitoringKegiatanController::class, 'destroy'])->name('monitoring.kegiatan.destroy');

Route::middleware('auth')->group(function () {
    // Approval pending page (no approval check needed for this route)
    Route::get('/approval/pending', [App\Http\Controllers\ApprovalController::class, 'pending'])->name('approval.pending');
    Route::get('/approval/rejected', [App\Http\Controllers\ApprovalController::class, 'rejected'])->name('approval.rejected');

    // Home/Dashboard
    Route::get('/home', function () {
        $kecamatanCount = 576; // fixed value for Jawa Tengah
        $kelurahanCount = 8560; // fixed value for Jawa Tengah
        $bulan = \Carbon\Carbon::now()->format('Y-m');
        $kegiatanCount = \App\Models\Kegiatan::where('bulan', $bulan)->count();

        return view('home', compact('kecamatanCount', 'kelurahanCount', 'kegiatanCount'));
    })->name('home');

    // Monitoring Rapat
    Route::get('/monitor', [MonitoringRapatController::class, 'index'])->name('monitor');
    Route::post('/monitor', [MonitoringRapatController::class, 'store'])->name('monitor.store');

    // Rencana Kegiatan (Planning Phase)
    Route::get('/rencana/kegiatan', [RencanaKegiatanController::class, 'index'])
        ->name('rencana.index');
    Route::post('/rencana/kegiatan', [RencanaKegiatanController::class, 'store'])
        ->name('rencana.store');
    Route::get('/rencana/kegiatan/{rencana}/edit', [RencanaKegiatanController::class, 'edit'])
        ->name('rencana.edit');
    Route::patch('/rencana/kegiatan/{rencana}', [RencanaKegiatanController::class, 'update'])
        ->name('rencana.update');
    Route::patch('/rencana/kegiatan/{rencana}/mark-as-ready', [RencanaKegiatanController::class, 'markAsReady'])
        ->name('rencana.markAsReady');
    Route::delete('/rencana/kegiatan/{rencana}', [RencanaKegiatanController::class, 'destroy'])
        ->name('rencana.destroy');

    // Monitoring Rapat (add delete action)
    Route::delete('/monitoring/rapat/{rapat}', [MonitoringRapatController::class, 'destroy'])
        ->name('monitoring.rapat.destroy');

    // Laporan Kegiatan
    Route::get('/laporan/kegiatan', [LaporanKegiatanController::class, 'index'])
        ->name('laporan.kegiatan');

    // Laporan Rapat
    Route::get('/laporan/rapat', [LaporanRapatController::class, 'index'])
        ->name('laporan.rapat');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Admin Only Routes
    Route::middleware('App\\Http\\Middleware\\EnsureUserIsMainAdmin')->group(function () {
        // Setup / User Management
        Route::get('/setup', function () {
            $users = User::with(['daerah'])
                ->latest()
                ->paginate(10);
            return view('setup', compact('users'));
        })->name('setup');

        // User Management Routes
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::patch('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');

        // Daerah (Province/Region) Routes
        Route::resource('daerah', App\Http\Controllers\DaerahController::class);

        // Per Wilayah Routes
        Route::resource('kecamatan', App\Http\Controllers\KecamatanController::class);
        Route::resource('kelurahan', App\Http\Controllers\KelurahanController::class);
        
        // Kota & Kabupaten Routes
        Route::resource('kota', KotaController::class)->parameters(['kota' => 'kota'])->except(['show']);
        Route::resource('kabupaten', KabupatenController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
