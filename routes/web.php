<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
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
    return view('layout');
});
Route::get('', [ContactController::class, 'layout'])->name('layout');
Route::get('/contacts', [ContactController::class, 'index'])->name('index');
Route::get('/contacts/create', [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contacts/store', [ContactController::class, 'store'])->name('contacts.store');
Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('show');
Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('destroy');
Route::put('/contacts/{id}', [ContactController::class, 'update'])->name('contacts.update');
Route::get('/contacts/{id}/edit', [ContactController::class, 'edit'])->name('contacts.edit');


