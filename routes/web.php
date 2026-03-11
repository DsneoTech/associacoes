<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PessoaController;
use App\Http\Controllers\ModeloController;

/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::get('/', [LoginController::class, 'index'])->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.authenticate');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ROTAS PROTEGIDAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    Route::post('/consult-vehicle', [HomeController::class, 'consultVehicle'])
        ->name('consult.vehicle');

    Route::post('/quit-item', [HomeController::class, 'quitItem'])
        ->name('quit.item');
});


Route::middleware('auth')->group(function () {

    Route::get('/pessoas',[PessoaController::class,'index']);

    Route::post('/pessoas',[PessoaController::class,'store']);

    Route::get('/pessoas/{id}',[PessoaController::class,'show']);

    Route::put('/pessoas/{id}',[PessoaController::class,'update']);

    Route::delete('/pessoas/{id}',[PessoaController::class,'destroy']);

});

Route::get('/pessoas/counters', [PessoaController::class, 'counters']);
Route::get('/pessoas/birthdays', [PessoaController::class, 'birthdays']);

Route::middleware('auth')->prefix('modelo')->group(function () {

    Route::get('/', [ModeloController::class,'index'])->name('modelo.list');

    Route::get('/criar', [ModeloController::class,'create'])->name('modelo.create');

    Route::post('/salvar', [ModeloController::class,'store'])->name('modelo.store');

    Route::get('/visualizar/{id}', [ModeloController::class,'show'])->name('modelo.show');

    Route::get('/editar/{id}', [ModeloController::class,'edit'])->name('modelo.edit');

    Route::post('/update/{id}', [ModeloController::class,'update'])->name('modelo.update');

    Route::get('/excluir/{id}', [ModeloController::class,'delete'])->name('modelo.delete');

    Route::get('/undo/{id}', [ModeloController::class,'undo'])->name('modelo.undo');

});