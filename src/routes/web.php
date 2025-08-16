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

/*Route::get('register', function () {
    return view('auth/register');
});
Route::get('login', function () {
    return view('auth/login');
});*/

Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'index']);
    Route::get('search', [AuthController::class, 'search']);
    Route::post('/', [AuthController::class, 'index']);
    Route::post('delete', [AuthController::class, 'delete']);
    //Route::post('export', [AuthController::class, 'export']);
});


/*Route::get('admin', function () {
    return view('admin');
});*/
/*Route::get('contact', function () {
    return view('contact');
});*/
Route::get('contact', [ContactController::class, 'index']);
Route::post('contact', [ContactController::class, 'confirm']);

/*Route::get('confirm', function () {
    return view('confirm');
});*/
Route::post('confirm', [ContactController::class, 'store']);
Route::get('thanks', function () {
    return view('thanks');
});
