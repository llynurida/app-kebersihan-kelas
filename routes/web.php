<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Kebersihan SMKN 1 MAJA
|--------------------------------------------------------------------------
*/

// 1. HALAMAN UTAMA
// Menampilkan form input penilaian dan tabel riwayat data
Route::get('/', [Controller::class, 'index'])->name('kelas.index');

// 2. SIMPAN PENILAIAN
// Menghubungkan form input nilai ke fungsi store di Controller
Route::post('/assessment/store', [Controller::class, 'store'])->name('assessment.store');

// 3. SIMPAN DATA KELAS BARU
// Agar sekolah bisa tambah daftar kelas (misal: X RPL 1) langsung dari aplikasi
Route::post('/classroom/store', [Controller::class, 'storeClassroom'])->name('classroom.store');

// 4. CETAK LAPORAN (PRINT)
// Membuka halaman khusus yang otomatis memicu print browser
Route::get('/kelas/print', [Controller::class, 'print'])->name('kelas.print');

// 5. DATA KELAS (Opsional)
// Jika kamu ingin melihat daftar kelas saja di halaman terpisah
Route::get('/data-kelas', function () {
    $classrooms = \App\Models\Classroom::all();
    return view('data_kelas', compact('classrooms'));
})->name('data.kelas');