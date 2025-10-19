<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\RepuestoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MovimientoController;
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

Route::get('/', function () {
    return view('welcome');
});


Route::resource('insumos', InsumoController::class);
Route::resource('repuestos', RepuestoController::class);
Route::resource('categorias', CategoriaController::class);
Route::resource('movimientos', MovimientoController::class);

Route::get('/repuestos/manage', [RepuestoController::class, 'manage'])->name('repuestos.manage');
Route::get('/insumos/manage', [InsumoController::class, 'manage'])->name('insumos.manage');
Route::get('/categorias/manage',[CategoriaController::class], 'manage')->name('categorias.manage');
Route::get('/movimientos/manage',[MovimientoController::class], 'manage')->name('movimientos.manage');