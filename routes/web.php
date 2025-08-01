<?php

use App\Http\Controllers\NinjaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Passing data in  route
Route::get('/ninjas', [
    NinjaController::class, 'index'//full namespace path
])->name('ninja.index');

Route::get("/ninjas/create",[
    NinjaController::class, 'create'//full namespace path
])->name('ninja.create');


// Route wild card or dynamic routing

Route::get("/ninjas/{id}", [
    NinjaController::class, 'show'//full namespace path
])->name('ninja.show');

Route::post('/ninjas', [NinjaController::class, 'store'])->name('ninja.store');


Route::delete("/ninjas/{id}", [
    NinjaController::class, 'destroy'//full namespace path
])->name('ninja.destroy');