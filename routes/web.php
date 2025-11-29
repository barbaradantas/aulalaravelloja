<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/admin', function () {
    return view('login');
})->name('login');



Route::middleware('auth')->group(function () {

    Route::get('/usuario', [UserController::class, 'index']) ->name('usuario');
    Route::get('/cadastro usuario', [UserController::class, 'create']) ->name('criar-usuario');
    Route::get('/usuario/alterar/{user}', [UserController::class, 'edit']) ->name('usuario.alterar');


    Route::get('/produtos', function () {
        return view('admin.produtos');
    })->name('produtos');

    Route::get('/painel', function () {
        return view('admin.dashboard');
    })->name('painel');

    Route::get('/logout', function () {
        Auth::logout();
        return redirect()->route('login');
    })->name('logout');

});

