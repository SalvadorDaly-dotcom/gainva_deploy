<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\ControlCebadoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\InsumosController;
use App\Http\Controllers\PermissionController;  
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PetitorioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|

Route::middleware(['auth', 'can:users.index'])->group(function () {
    Route::resource('/users', UsuarioController::class)->names('users');
});
*/
Route::get('/', function () {
    return redirect('/login'); // Redirecciona a /ruta-destino
});

//Route::view('/', 'welcome');

Route::get('dashboard', [InventarioController::class, 'dashboardIndex'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');



Route::group(['middleware' => 'auth'], function() {

    // Endpoint para datos de insumos en dashboard
    Route::get('dashboard/insumos-json', [InventarioController::class, 'insumosDashboard'])->name('dashboard.insumos-json');
    Route::get('dashboard/kpis-json', [InventarioController::class, 'kpiDashboard'])->name('dashboard.kpis-json');
    Route::get('dashboard/alertas-json', [InventarioController::class, 'alertasDashboard'])->name('dashboard.alertas-json');
    Route::get('dashboard/vencimientos-json', [InventarioController::class, 'vencimientosDashboard'])->name('dashboard.vencimientos-json');
    Route::resource('users', UsuarioController::class)->except([
        'show'
    ])->middleware('permission:users.index');


    Route::resource('almacen', AlmacenController::class)->except([
        'show'
    ])->middleware('permission:almacen.index');


    Route::resource('control_cebado',ControlCebadoController::class)->except([
        'show'
    ])->middleware('permission:control_cebado.index');



    Route::resource('inventario', InventarioController::class)->except([
        'show'
    ])->middleware('permission:inventario.index');


    Route::put('/inventario/actualizar/{idInventario}', [InventarioController::class, 'updateInventario']);



    Route::resource('movimiento_almacen', MovimientoController::class)->except([
        'show'
    ]);

    Route::resource('insumos', InsumosController::class)->except([
        'show'
    ]);

    Route::get('permisos', [PermissionController::class, 'index'])->name('permisos.index')->middleware('permission:permisos.index');
     

    
    Route::resource('roles', RoleController::class)->middleware('permission:role.index');
    


    Route::resource('petitorio', PetitorioController::class)->middleware('permission:petitorio.index');

    

    Route::get('/movimiento_almacen/get-movimientos/{insumoId}', [MovimientoController::class, 'getMovimientos']);


    Route::get('/movimiento_almacen/get-navegacion/{insumoId}', [MovimientoController::class, 'getNavegacion'])->name('movimiento_almacen.getNavegacion');

    Route::get('/movimiento_almacen/show-movimiento/{movimientoId}', [MovimientoController::class, 'showMovimiento'])->name('movimiento_almacen.showMovimiento');

    Route::post('/movimiento_almacen/store-movimiento', [MovimientoController::class, 'storeMovimiento'])->name('movimiento_almacen.storeMovimiento');

    Route::put('/movimiento_almacen/update-movimiento/{movimientoId}', [MovimientoController::class, 'updateMovimiento'])->name('movimiento_almacen.updateMovimiento');



    Route::get('/ruleFiltrosSet', [ControlCebadoController::class, 'ruleFiltrosSet'])->name('control_cebado.ruleFiltrosSet');

    Route::get('/table-control-cebado', [ControlCebadoController::class, 'table'])->name('control_cebado.table');
    
    Route::get('/almacen/karness/{almacen}/{insumoId}', [AlmacenController::class, 'karness'])->name('almacen.karness');


    
});

require __DIR__.'/auth.php';