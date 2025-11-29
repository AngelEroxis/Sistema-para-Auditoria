<?php

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ReunionController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\CotizacionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
//pdf
Route::get('/cotizacion/pdf/{dato}',[CotizacionController::class,'pdf'])->name('cotizacion.pdf');
Route::get('/venta/pdf/{dato}',[VentaController::class,'pdf'])->name('venta.pdf');

Route::resource('/productos',ProductoController::class);
Route::resource('/user',UserController::class);
Route::resource('/empleado',EmpleadoController::class);
Route::resource('/cliente',ClienteController::class);
Route::resource('/categoria',CategoriaController::class);
Route::resource('/pedidos',PedidoController::class);
Route::resource('/carrito',CarritoController::class);
Route::resource('/reunion',ReunionController::class);
Route::resource('/cotizacion',CotizacionController::class);
Route::resource('/venta',VentaController::class);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();
