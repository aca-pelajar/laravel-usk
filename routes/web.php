<?php

use App\Http\Controllers\CrudController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\PicController;
use App\Http\Controllers\InstrukturController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/coba', function () {
    return view('coba.index');
});

Route::get('/tambah', [CalculatorController::class,'ViewTambah']);

Route::post('tambah/store', [CalculatorController::class,'tambahAction'])->name('tambah.store');

Route::get('/kurang', [CalculatorController::class,'ViewKurang']);

Route::post('kurang/store', [CalculatorController::class,'kurangAction'])->name('kurang.store');

Route::get('/kali', [CalculatorController::class,'ViewKali']);

Route::post('kali/store', [CalculatorController::class,'kaliAction'])->name('kali.store');

Route::get('/bagi', [CalculatorController::class,'ViewBagi']);

Route::post('bagi/store', [CalculatorController::class,'bagiAction'])->name('bagi.store');



Route::get('index', [CrudController::class,'index'])->name('crud');

Route::get('create', [CrudController::class,'create'])->name('crud.create');

Route::post('crud/store', [CrudController::class,'store'])->name('crud.store');

Route::get('crud/{id}', [CrudController::class,'edit'])->name('crud.edit');

Route::put('crud/update/{id}', [CrudController::class,'update'])->name('crud.update');

Route::delete('crud/delete/{id}', [CrudController::class,'destroy'])->name('crud.destroy');



Route::get('login', [AuthController::class,'index'])->name('login');
Route::post('store/login', [AuthController::class,'store'])->name('store.login');
Route::get('dashboard/pic', [PicController::class,'index'])->name('pic');
Route::post('logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::post('dashboard/pic', [PicController::class,'index'])->name('pic');
    Route::get('dashboard/instruktur', [InstrukturController::class,'index'])->name('instruktur');
});

Route::middleware(['auth', 'PIC'])->group(function () {
    Route::get('dashboard/pic', [InstrukturController::class, 'index'])->name('pic');
});

Route::middleware(['auth', 'INST'])->group(function () {
    Route::get('dashboard/instruktur', [InstrukturController::class, 'index'])->name('instruktur');
    Route::get('index/instruktur', [InstrukturController::class, 'indexManageStudent']);
    Route::get('create/student/instruktur', [InstrukturController::class, 'create']);
    Route::post('store.student.instruktur', [InstrukturController::class,'store'])->name('store.student.instruktur');
    Route::get('edit/student/instruktur/{id}', [InstrukturController::class, 'edit'])->name('edit.student.instruktur');
    Route::put('update/student/instruktur/{id}', [InstrukturController::class, 'update'])->name('update.student.instruktur');
    Route::delete('delete/student/instruktur/{id}', [InstrukturController::class, 'destroy'])->name('destroy.student.instruktur');
});
