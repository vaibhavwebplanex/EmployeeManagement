<?php

use App\Http\Controllers\AdminPermissionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminRoleController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\EmployeeController;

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
Route::get('/dashboard1', function () {
    return 'Laravel Public Route Working!';
});
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:Super Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('roles', AdminRoleController::class)->except(['show']);
        Route::resource('permissions', AdminPermissionController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('employees', EmployeeController::class)->except(['show']);
    });

Route::get('/debug-session', function () {
    session()->put('debug_test', 'session_working');

    return [
        'session_driver' => config('session.driver'),
        'session_read' => session()->get('debug_test'),
        'session_id' => session()->getId(),
    ];
});
require __DIR__ . '/auth.php';
