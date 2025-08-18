<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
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


//contact
Route::get('/', [ContactController::class, 'index']);
Route::post('/', [ContactController::class, 'confirm']);

//confirm
Route::post('confirm', [ContactController::class, 'store']);

//thanks
Route::get('thanks', function () {
    return view('thanks');
});

//admin
Route::middleware('auth')->group(function () {
    Route::get('admin', [AuthController::class, 'index']);
    Route::get('admin/search', [AuthController::class, 'search']);
    Route::post('admin', [AuthController::class, 'index']);
    Route::post('admin/delete', [AuthController::class, 'delete']);
    Route::get('admin/delete', [AuthController::class, 'index']);
});

//register Fortify既定
//login Fortify既定