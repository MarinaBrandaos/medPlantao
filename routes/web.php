<?php

use App\Http\Controllers\ContratanteController;
use App\Http\Controllers\MedicoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use PHPUnit\Framework\Attributes\Group;

//Rotas públicas
Route::get('/', [UserController::class, 'index'])
    ->name('home');

Route::get('/login', [UserController::class, 'loginForm'])
    ->name('login');

Route::get('/register', [UserController::class, 'create'])
    ->name('register');

//Rotas de autenticação
// Route::middleware(['web'])->group(function () {
    Route::post('/register/submit', [UserController::class, 'store'])
        ->name('register.submit');

    Route::post('/login', [UserController::class, 'login'])
        ->name('login.submit');

    Route::post('/logout', [UserController::class, 'destroy'])
        ->name('logout');

    Route::get('/check-email',[UserController::class, 'checkEmail'])
        ->name('check.email');
// });


//Rotas protegidas
Route::middleware(['check', 'checkDoc'])->group(function(){
    Route::get('/dashboard/medico', [MedicoController::class, 'index'])
        ->name('medico.dashboard');
});
//Rotas protegidas
Route::middleware(['check', 'checkHosp'])->group(function(){
    Route::get('/dashboard/contratante', [ContratanteController::class, 'index'])
        ->name('contratante.dashboard');
});


