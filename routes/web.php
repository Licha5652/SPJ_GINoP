<?php

use App\Http\Controllers\FamiliarController;
use App\Http\Controllers\PersonalController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserPasswordController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ActoAdministrativoController;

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

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'check.user.active'])->group(function () {
    Route::resource('personal', PersonalController::class);
    Route::get('/personal/{id}/ficha-pdf', [PersonalController::class, 'fichaPdf'])->name('personal.ficha_pdf');
});


Route::middleware(['auth', 'check.user.active'])->group(function () {

    // CRUD Usuarios
    Route::get('/usuarios', [UserController::class, 'index'])
        ->name('users.index')
        ->middleware('can:users.index');

    Route::get('/usuarios/create', [UserController::class, 'create'])
        ->name('users.create')
        ->middleware('can:users.create');

    Route::post('/usuarios', [UserController::class, 'store'])
        ->name('users.store')
        ->middleware('can:users.create');

    Route::get('/usuarios/{user}', [UserController::class, 'show'])
        ->name('users.show')
        ->middleware('can:users.show');

    Route::get('/usuarios/{user}/edit', [UserController::class, 'edit'])
        ->name('users.edit')
        ->middleware('can:users.edit');

    Route::put('/usuarios/{user}', [UserController::class, 'update'])
        ->name('users.update')
        ->middleware('can:users.edit');

    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy')
        ->middleware('can:users.destroy');

    // Cambio de contraseña por admin
    Route::get('/usuarios/{user}/cambiar-password', [UserController::class, 'editPasswordAdmin'])
        ->name('users.password.edit')
        ->middleware('can:users.change_password');

    Route::put('/usuarios/{user}/cambiar-password', [UserController::class, 'updatePasswordAdmin'])
        ->name('users.password.update')
        ->middleware('can:users.change_password');

    // Cambio de contraseña propio
    Route::get('/mi-password', [UserPasswordController::class, 'edit'])
        ->name('profile.password.edit');

    Route::put('/mi-password', [UserPasswordController::class, 'update'])
        ->name('profile.password.update');
});
//FAMILIARES
Route::middleware(['auth', 'check.user.active'])->group(function () {
    Route::get('/familiares', [FamiliarController::class, 'index'])->name('familiar.index');

    Route::get('/familiares/create/{id_personal}', [FamiliarController::class, 'create'])
        ->name('familiar.create');

    Route::post('/familiares', [FamiliarController::class, 'store'])
        ->name('familiar.store');

    Route::get('/familiares/{id}/show/{id_personal}', [FamiliarController::class, 'show'])
        ->name('familiar.show');

    Route::get('/familiares/{id}/edit/{id_personal}', [FamiliarController::class, 'edit'])
        ->name('familiar.edit');

    Route::put('/familiares/{id}/{id_personal}', [FamiliarController::class, 'update'])
        ->name('familiar.update');

    Route::delete('/familiares/{id}/{id_personal}', [FamiliarController::class, 'destroy'])
        ->name('familiar.destroy');
});


Route::middleware(['auth', 'check.user.active'])->group(function () {

    // CRUD Roles
    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.index')
        ->middleware('can:roles.index');

    Route::get('/roles/create', [RoleController::class, 'create'])
        ->name('roles.create')
        ->middleware('can:roles.create');

    Route::post('/roles', [RoleController::class, 'store'])
        ->name('roles.store')
        ->middleware('can:roles.create');

    Route::get('/roles/{role}', [RoleController::class, 'show'])
        ->name('roles.show')
        ->middleware('can:roles.show');

    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->name('roles.edit')
        ->middleware('can:roles.edit');

    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->name('roles.update')
        ->middleware('can:roles.edit');

    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->name('roles.destroy')
        ->middleware('can:roles.destroy');
});

// ACTOS ADMINISTRATIVOS
Route::middleware(['auth', 'check.user.active'])->group(function () {

    Route::get('/actos-administrativos/create/{id_personal}', [ActoAdministrativoController::class, 'create'])
        ->name('acto_administrativo.create');

    Route::post('/actos-administrativos', [ActoAdministrativoController::class, 'store'])
        ->name('acto_administrativo.store');

    Route::get('/actos-administrativos/{id}/edit/{id_personal}', [ActoAdministrativoController::class, 'edit'])
        ->name('acto_administrativo.edit');

    Route::put('/actos-administrativos/{id}/{id_personal}', [ActoAdministrativoController::class, 'update'])
        ->name('acto_administrativo.update');

    Route::delete('/actos-administrativos/{id}/{id_personal}', [ActoAdministrativoController::class, 'destroy'])
        ->name('acto_administrativo.destroy');
});
