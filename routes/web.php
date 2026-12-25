<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\JadwalSeminarController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $programStudis = Schema::hasTable('program_studis')
        ? ProgramStudi::orderBy('jenjang')->orderBy('nama')->get()
        : collect();

    $fasilitas = Schema::hasTable('fasilitas')
        ? DB::table('fasilitas')->orderByDesc('id')->get()
        : collect();

    $beritas = Schema::hasTable('beritas')
        ? DB::table('beritas')->orderByDesc('id')->get()
        : collect();

    $jadwalSeminars = Schema::hasTable('jadwal_seminars')
        ? DB::table('jadwal_seminars')->orderByDesc('id')->get()
        : collect();

    return view('beranda', compact(
        'programStudis',
        'fasilitas',
        'beritas',
        'jadwalSeminars'
    ));
})->name('beranda');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'totalProdi' => Schema::hasTable('program_studis') ? ProgramStudi::count() : 0,
                'totalFasilitas' => Schema::hasTable('fasilitas') ? DB::table('fasilitas')->count() : 0,
                'totalDosen' => Schema::hasTable('dosens') ? DB::table('dosens')->count() : 0,
                'totalBerita' => Schema::hasTable('beritas') ? DB::table('beritas')->count() : 0,
                'totalSeminar' => Schema::hasTable('jadwal_seminars') ? DB::table('jadwal_seminars')->count() : 0,
            ]);
        })->name('dashboard');

        Route::resource('program-studi', ProgramStudiController::class)->except(['show']);

        Route::resource('fasilitas', FasilitasController::class)
            ->parameters(['fasilitas' => 'fasilitas']);

        Route::resource('dosen', DosenController::class);

        Route::resource('berita', BeritaController::class)
            ->parameters(['berita' => 'berita']);

        Route::resource('jadwal-seminar', JadwalSeminarController::class)
            ->parameters(['jadwal-seminar' => 'jadwalSeminar']);

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
