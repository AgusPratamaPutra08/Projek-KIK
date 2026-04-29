<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EbtController;
use App\Http\Controllers\PtController;
use App\Http\Controllers\PigController;
use App\Http\Controllers\SdgController;
use App\Http\Controllers\IaController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EbtController as AdminEbtController;
use App\Http\Controllers\Admin\IaController as AdminIaController;
use App\Http\Controllers\Admin\PigController as AdminPigController;
use App\Http\Controllers\Admin\SdgController as AdminSdgController;
use App\Http\Controllers\IndikasiGeografisController;
use App\Http\Controllers\Admin\IndikasiGeografisController as AdminIndikasiGeografisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [BerandaController::class, 'index'])->name('user.app');
Route::get('/region-data', [BerandaController::class, 'getRegionData'])->name('region.data');

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');
Route::get('/search/global', function() {
    return 'Fitur pencarian global belum tersedia.';
})->name('search.global');
 

//EBT
Route::get('/list/ebtlist', [EbtController::class, 'index'])->name('list.ebtlist');
// Tampilkan detail berdasarkan ID
Route::get('/ebt/{id}', [EbtController::class, 'show'])->name('ebt.show');

//PT
Route::get('/list/ptlist', [PtController::class, 'index'])->name('list.ptlist');
// Tampilkan detail berdasarkan ID
Route::get('/pt/{id}', [PtController::class, 'show'])->name('pt.show');

//PIG
Route::get('/list/piglist', [PigController::class, 'index'])->name('list.piglist');
// Tampilkan detail berdasarkan ID
Route::get('/pig/{id}', [PigController::class, 'show'])->name('pig.show');

//SDG
Route::get('/list/sdglist', [SdgController::class, 'index'])->name('list.sdglist');
// Tampilkan detail berdasarkan ID
Route::get('/sdg/{id}', [SdgController::class, 'show'])->name('sdg.show');

//IA
Route::get('/list/ialist', [IaController::class, 'index'])->name('list.ialist');
// Tampilkan detail berdasarkan ID
Route::get('/ia/{id}', [IaController::class, 'show'])->name('ia.show');

// Indikasi Geografis (Trademark)
Route::get('/list/iglist', [IndikasiGeografisController::class, 'index'])->name('list.iglist');
// Tampilkan detail berdasarkan ID
Route::get('/ig/{id}', [IndikasiGeografisController::class, 'show'])->name('ig.show');

// Route template yang bisa diakses publik (tanpa login) - HARUS DI ATAS ADMIN ROUTES
Route::get('admin/indikasi-geografis/template', [IndikasiGeografisController::class, 'template'])->name('admin.indikasi-geografis.template');

// Route halaman blade download template
Route::get('admin/indikasi-geografis/download-template', function() {
    return view('admin.indikasi-geografis.download-template');
})->name('admin.indikasi-geografis.template.page');

// Route download file excel
Route::get('admin/indikasi-geografis/template-download', [IndikasiGeografisController::class, 'template'])->name('admin.indikasi-geografis.template.download');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/realtime', [DashboardController::class, 'realtime'])->name('dashboard.realtime');
    
    // EBT Management
    Route::resource('ebt', AdminEbtController::class);
    // Route import excel EBT (diletakkan di luar group agar selalu terdaftar)
    Route::post('ebt/import', [App\Http\Controllers\Admin\EbtController::class, 'import'])->name('ebt.import');
    // Route download template excel EBT
    Route::get('ebt/template', [App\Http\Controllers\Admin\EbtController::class, 'template'])->name('ebt.template');
    
    // Apply large upload middleware to EBT store and update routes
    Route::post('ebt', [App\Http\Controllers\Admin\EbtController::class, 'store'])->name('ebt.store')->middleware('large.upload');
    Route::put('ebt/{ebt}', [App\Http\Controllers\Admin\EbtController::class, 'update'])->name('ebt.update')->middleware('large.upload');

    // SDG Management
    Route::resource('sdg', App\Http\Controllers\Admin\SdgController::class);
    Route::post('sdg/import', [App\Http\Controllers\Admin\SdgController::class, 'import'])->name('sdg.import');
    // Route download template excel SDG
    Route::get('sdg/template', [App\Http\Controllers\Admin\SdgController::class, 'template'])->name('sdg.template');
    
    // Apply large upload middleware to SDG store and update routes
    Route::post('sdg', [App\Http\Controllers\Admin\SdgController::class, 'store'])->name('sdg.store')->middleware('large.upload');
    Route::put('sdg/{sdg}', [App\Http\Controllers\Admin\SdgController::class, 'update'])->name('sdg.update')->middleware('large.upload');

    // IA Management
    Route::resource('ia', App\Http\Controllers\Admin\IaController::class);
    Route::post('ia/import', [App\Http\Controllers\Admin\IaController::class, 'import'])->name('ia.import');
    // Route download template excel IA
    Route::get('ia/template', [App\Http\Controllers\Admin\IaController::class, 'template'])->name('ia.template');
    
    // Apply large upload middleware to IA store and update routes
    Route::post('ia', [App\Http\Controllers\Admin\IaController::class, 'store'])->name('ia.store')->middleware('large.upload');
    Route::put('ia/{ia}', [App\Http\Controllers\Admin\IaController::class, 'update'])->name('ia.update')->middleware('large.upload');

    // PIG Management
    Route::resource('pig', App\Http\Controllers\Admin\PigController::class);
    // Route import excel PIG
    Route::post('pig/import', [App\Http\Controllers\Admin\PigController::class, 'import'])->name('pig.import');
    // Route download template excel PIG
    Route::get('pig/template', [App\Http\Controllers\Admin\PigController::class, 'template'])->name('pig.template');
    
    // Apply large upload middleware to PIG store and update routes
    Route::post('pig', [App\Http\Controllers\Admin\PigController::class, 'store'])->name('pig.store')->middleware('large.upload');
    Route::put('pig/{pig}', [App\Http\Controllers\Admin\PigController::class, 'update'])->name('pig.update')->middleware('large.upload');

    // Indikasi Geografis Management
    Route::resource('indikasi-geografis', App\Http\Controllers\Admin\IndikasiGeografisController::class);
    // Route import excel Indikasi Geografis
    Route::post('indikasi-geografis/import', [IndikasiGeografisController::class, 'import'])->name('indikasi-geografis.import');

    // PT Management
    Route::resource('pt', App\Http\Controllers\Admin\PtController::class);
    // Route import excel PT
    Route::post('pt/import', [App\Http\Controllers\Admin\PtController::class, 'import'])->name('pt.import');
    // Route download template excel PT
    Route::get('pt/template', [App\Http\Controllers\Admin\PtController::class, 'template'])->name('pt.template');
    
    // Apply large upload middleware to PT store and update routes
    Route::post('pt', [App\Http\Controllers\Admin\PtController::class, 'store'])->name('pt.store')->middleware('large.upload');
    Route::put('pt/{pt}', [App\Http\Controllers\Admin\PtController::class, 'update'])->name('pt.update')->middleware('large.upload');

    // Berita Management
    Route::resource('berita', App\Http\Controllers\Admin\BeritaController::class);
    Route::get('approval', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'index'])->name('approval.index');
    Route::post('approval/{id}/approve', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'approve'])->name('approval.approve');
    Route::delete('approval/{id}', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'destroy'])->name('approval.destroy');
    Route::get('profile/edit', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'editProfile'])->name('profile.edit');
    Route::post('profile/update', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'updateProfile'])->name('profile.update');
    Route::post('profile/check-password', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'checkPassword'])->name('profile.checkPassword');
});

// Route test untuk debugging
Route::get('test-template', function() {
    return 'Route test berfungsi!';
});




