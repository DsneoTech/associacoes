<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PessoaController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\SubRubricaController;
use App\Http\Controllers\RubricaController;
use App\Http\Controllers\TipoVeiculoController;
use App\Http\Controllers\MotoristaController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\PermissaoController;
use App\Http\Controllers\MovimentoController;
use App\Http\Controllers\AssociadoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\VeiculoController;
use App\Http\Controllers\VistoriaController;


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

    Route::put('/update/{id}', [ModeloController::class,'update'])->name('modelo.update');

    Route::get('/excluir/{id}', [ModeloController::class,'delete'])->name('modelo.delete');

    Route::get('/undo/{id}', [ModeloController::class,'undo'])->name('modelo.undo');

});

Route::prefix('marca')->name('marca.')->group(function () {

    Route::get('/', [MarcaController::class, 'index'])->name('index');

    Route::get('/create', [MarcaController::class, 'create'])->name('create');
    Route::post('/', [MarcaController::class, 'store'])->name('store');

    Route::get('/{id}/edit', [MarcaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [MarcaController::class, 'update'])->name('update');

    Route::delete('/{id}', [MarcaController::class, 'destroy'])->name('destroy');

    Route::get('/{id}', [MarcaController::class, 'show'])->name('show');

    Route::get('/search', [MarcaController::class, 'search'])->name('search');

    Route::patch('/{id}/ativar', [MarcaController::class, 'activate'])->name('activate');
});

Route::middleware('auth')->prefix('subrubrica')->group(function () {

    Route::get('/', [SubRubricaController::class, 'index'])->name('subrubrica.list');

    Route::get('/create', [SubRubricaController::class, 'create'])->name('subrubrica.create');

    Route::post('/salvar', [SubRubricaController::class, 'store'])->name('subrubrica.store');

    Route::get('/visualizar/{id}', [SubRubricaController::class, 'show'])->name('subrubrica.show');

    Route::get('/editar/{id}', [SubRubricaController::class, 'edit'])->name('subrubrica.edit');

    Route::put('/update/{id}', [SubRubricaController::class, 'update'])->name('subrubrica.update');

    Route::delete('/excluir/{id}', [SubRubricaController::class, 'destroy'])->name('subrubrica.destroy');

    Route::put('/ativar/{id}', [SubRubricaController::class, 'ativar'])->name('subrubrica.ativar');
});

Route::prefix('rubrica')->group(function () {

    Route::get('/', [RubricaController::class, 'index'])->name('rubrica.list');

    Route::get('/criar', [RubricaController::class, 'create'])->name('rubrica.create');

    Route::post('/store', [RubricaController::class, 'store'])->name('rubrica.store');

    Route::get('/edit/{id}', [RubricaController::class, 'edit'])->name('rubrica.edit');

    Route::put('/update/{id}', [RubricaController::class, 'update'])->name('rubrica.update');

    Route::delete('/delete/{id}', [RubricaController::class, 'delete'])->name('rubrica.delete');

    Route::put('/undo/{id}', [RubricaController::class, 'undo'])->name('rubrica.undo');

    Route::get('/show/{id}', [RubricaController::class, 'show'])->name('rubrica.show');
    
});

Route::middleware('auth')
    ->prefix('typevehicle')
    ->name('typevehicle.')
    ->group(function () {

        Route::get('/', [TipoVeiculoController::class, 'index'])
            ->name('index');

        Route::get('/create', [TipoVeiculoController::class, 'create'])
            ->name('create');

        Route::post('/', [TipoVeiculoController::class, 'store'])
            ->name('store');

        Route::get('/{id}', [TipoVeiculoController::class, 'show'])
            ->name('show');

        Route::get('/{id}/edit', [TipoVeiculoController::class, 'edit'])
            ->name('edit');

        Route::put('/{id}', [TipoVeiculoController::class, 'update'])
            ->name('update');

        Route::delete('/{id}', [TipoVeiculoController::class, 'destroy'])
            ->name('destroy');

        Route::patch('/{id}/restore', [TipoVeiculoController::class, 'restore'])
            ->name('restore');
    });

Route::middleware('auth')
    ->prefix('motorist')
    ->name('motorist.')
    ->group(function () {

        Route::get('/', [MotoristaController::class, 'index'])
            ->name('index');

        Route::get('/create', [MotoristaController::class, 'create'])
            ->name('create');

        Route::post('/', [MotoristaController::class, 'store'])
            ->name('store');

        Route::get('/cities/{idState}', [MotoristaController::class, 'citiesByState'])
            ->name('cities');

        Route::get('/{id}', [MotoristaController::class, 'show'])
            ->name('show');

        Route::get('/{id}/edit', [MotoristaController::class, 'edit'])
            ->name('edit');

        Route::put('/{id}', [MotoristaController::class, 'update'])
            ->name('update');

        Route::delete('/{id}', [MotoristaController::class, 'destroy'])
            ->name('destroy');

        Route::patch('/{id}/restore', [MotoristaController::class, 'restore'])
            ->name('restore');
    });

Route::middleware('auth')
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        Route::get('/', [FuncionarioController::class, 'index'])
            ->name('index');

        Route::get('/create', [FuncionarioController::class, 'create'])
            ->name('create');

        Route::post('/', [FuncionarioController::class, 'store'])
            ->name('store');

        Route::get('/cities/{idState}', [FuncionarioController::class, 'citiesByState'])
            ->name('cities');

        Route::get('/{id}', [FuncionarioController::class, 'show'])
            ->name('show');

        Route::get('/{id}/edit', [FuncionarioController::class, 'edit'])
            ->name('edit');

        Route::put('/{id}', [FuncionarioController::class, 'update'])
            ->name('update');

        Route::delete('/{id}', [FuncionarioController::class, 'destroy'])
            ->name('destroy');

        Route::patch('/{id}/restore', [FuncionarioController::class, 'restore'])
            ->name('restore');

        Route::patch('/{id}/reset-password', [FuncionarioController::class, 'resetPassword'])
            ->name('reset-password');
    });

Route::middleware('auth')
    ->prefix('permission')
    ->name('permission.')
    ->group(function () {
        Route::get('/', [PermissaoController::class, 'index'])->name('index');
        Route::get('/create', [PermissaoController::class, 'create'])->name('create');
        Route::post('/', [PermissaoController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PermissaoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PermissaoController::class, 'update'])->name('update');
        Route::delete('/{id}', [PermissaoController::class, 'destroy'])->name('destroy');
    });

Route::middleware('auth')
    ->prefix('movement')
    ->name('movement.')
    ->group(function () {


    Route::get('/', 
        [MovimentoController::class,'index']
    )->name('index');


    Route::get('/create',
        [MovimentoController::class,'create']
    )->name('create');


    Route::post('/',
        [MovimentoController::class,'store']
    )->name('store');


    Route::get('/{id}',
        [MovimentoController::class,'show']
    )->name('show');


    Route::get('/{id}/edit',
        [MovimentoController::class,'edit']
    )->name('edit');


    Route::put('/{id}',
        [MovimentoController::class,'update']
    )->name('update');


    Route::delete('/{id}',
        [MovimentoController::class,'destroy']
    )->name('destroy');


    Route::patch('/{id}/restore',
        [MovimentoController::class,'restore']
    )->name('restore');


    Route::patch('/{id}/enable',
        [MovimentoController::class,'enable']
    )->name('enable');


    Route::patch('/{id}/disable',
        [MovimentoController::class,'disable']
    )->name('disable');


});

Route::middleware('auth')
    ->prefix('associate')
    ->name('associate.')
    ->group(function () {

        Route::get(
            '/',
            [AssociadoController::class, 'index']
        )->name('index');

        Route::get(
            '/disabled',
            [AssociadoController::class, 'disabled']
        )->name('disabled');

        Route::get(
            '/create',
            [AssociadoController::class, 'create']
        )->name('create');

        Route::post(
            '/',
            [AssociadoController::class, 'store']
        )->name('store');

        /*
         * Rotas fixas precisam ficar antes de /{id}.
         */
        Route::get(
            '/cities/{idState}',
            [AssociadoController::class, 'citiesByState']
        )->name('cities');

        Route::get(
            '/{id}/disable-reason',
            [AssociadoController::class, 'disableReason']
        )->name('disable-reason');

        Route::get(
            '/{id}',
            [AssociadoController::class, 'show']
        )->name('show');

        Route::get(
            '/{id}/edit',
            [AssociadoController::class, 'edit']
        )->name('edit');

        Route::put(
            '/{id}',
            [AssociadoController::class, 'update']
        )->name('update');

        Route::delete(
            '/{id}',
            [AssociadoController::class, 'destroy']
        )->name('destroy');

        Route::patch(
            '/{id}/restore',
            [AssociadoController::class, 'restore']
        )->name('restore');
    });


Route::middleware('auth')
    ->prefix('event')
    ->name('event.')
    ->group(function () {

        Route::get(
            '/',
            [EventoController::class, 'index']
        )->name('index');

        Route::get(
            '/create',
            [EventoController::class, 'create']
        )->name('create');

        Route::post(
            '/',
            [EventoController::class, 'store']
        )->name('store');

        /*
         * A busca precisa ficar antes de /{id}.
         */
        Route::get(
            '/associates/search',
            [EventoController::class, 'searchAssociates']
        )->name('associates.search');

        Route::get(
            '/{id}',
            [EventoController::class, 'show']
        )->name('show');

        Route::get(
            '/{id}/edit',
            [EventoController::class, 'edit']
        )->name('edit');

        Route::put(
            '/{id}',
            [EventoController::class, 'update']
        )->name('update');

        Route::delete(
            '/{id}',
            [EventoController::class, 'destroy']
        )->name('destroy');

        Route::patch(
            '/{id}/restore',
            [EventoController::class, 'restore']
        )->name('restore');

        Route::post(
            '/{id}/progress',
            [EventoController::class, 'storeProgress']
        )->name('progress.store');

        Route::delete(
            '/{id}/progress/{idProgress}',
            [EventoController::class, 'destroyProgress']
        )->name('progress.destroy');

        Route::patch(
            '/{id}/progress/{idProgress}/restore',
            [EventoController::class, 'restoreProgress']
        )->name('progress.restore');

        Route::get(
            '/{id}/progress/{idProgress}/annexes',
            [EventoController::class, 'annexes']
        )->name('progress.annexes');

        Route::delete(
            '/{id}/progress/{idProgress}/annexes/{idAnnex}',
            [EventoController::class, 'destroyAnnex']
        )->name('progress.annexes.destroy');
    });

Route::middleware('auth')
    ->prefix('vehicle')
    ->group(function () {

        Route::get(
            '/',
            [VeiculoController::class, 'index']
        )->name('vehicle.index');

        Route::get(
            '/create',
            [VeiculoController::class, 'create']
        )->name('vehicle.create');

        Route::post(
            '/',
            [VeiculoController::class, 'store']
        )->name('vehicle.store');

        Route::get(
            '/disabled',
            [VeiculoController::class, 'disabled']
        )->name('vehicle.disabled');

        /*
         * IMPORTANTE:
         * estas rotas precisam ficar antes de /{id}.
         */

        Route::post(
            '/fipe/update-all',
            [VeiculoController::class, 'updateAllFipe']
        )->name('vehicle.fipe.update-all');

        Route::get(
            '/{id}',
            [VeiculoController::class, 'show']
        )->name('vehicle.show');

        Route::get(
            '/{id}/edit',
            [VeiculoController::class, 'edit']
        )->name('vehicle.edit');

        Route::put(
            '/{id}',
            [VeiculoController::class, 'update']
        )->name('vehicle.update');

        Route::delete(
            '/{id}',
            [VeiculoController::class, 'destroy']
        )->name('vehicle.destroy');

        Route::patch(
            '/{id}/restore',
            [VeiculoController::class, 'restore']
        )->name('vehicle.restore');

        Route::get(
            '/{id}/disable-reason',
            [VeiculoController::class, 'disableReason']
        )->name('vehicle.disable-reason');

        Route::post(
            '/{id}/fipe/update',
            [VeiculoController::class, 'updateFipe']
        )->name('vehicle.fipe.update');
    });

Route::middleware('auth')
    ->prefix('overhaul')
    ->group(function () {

        Route::get(
            '/',
            [VistoriaController::class, 'index']
        )->name('overhaul.index');

        Route::post(
            '/vehicle/{idVehicle}',
            [VistoriaController::class, 'preRegistration']
        )->name('overhaul.pre-registration');

        Route::get(
            '/{idInspection}/create',
            [VistoriaController::class, 'create']
        )->name('overhaul.create');

        Route::post(
            '/{idInspection}',
            [VistoriaController::class, 'store']
        )->name('overhaul.store');

        Route::get(
            '/{idInspection}',
            [VistoriaController::class, 'show']
        )->name('overhaul.show');

        Route::get(
            '/{idInspection}/pdf',
            [VistoriaController::class, 'pdf']
        )->name('overhaul.pdf');

        Route::post(
            '/vehicle/fipe/calculate',
            [VeiculoController::class, 'calculateFipe']
        )
            ->middleware('auth')
            ->name('vehicle.fipe.calculate');

        Route::get(
            '/vehicle/fipe/years',
            [VeiculoController::class, 'fipeYears']
        )->name('vehicle.fipe.years');

    });