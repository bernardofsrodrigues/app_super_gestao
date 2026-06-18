<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\PrincipalController;
use \App\Http\Controllers\ContatoController;
use App\Http\Controllers\FornecedorController;
use \App\Http\Controllers\SobreNosController;
use App\Http\Controllers\TesteController;

/*Route::get('/contato/{nome}/{categoria_id}', function(string $nome, string $sobrenome = '.') {
    echo $nome . ' ' . $sobrenome;
})->where('categoria_id', '[0-9]+')->where('nome', '[A-Za-z]+');
Route::get('/rota1', function() {})->name('site.rota1');
Route::get('/rota2', function() {return redirect()->route('site.rota1');})->name('site.rota2');*/

Route::get('/', [PrincipalController::class, 'principal'])->name('site.index');
Route::get('/contato', [ContatoController::class, 'contato'])->name('site.contato');
Route::get('/sobre-nos', [SobreNosController::class, 'SobreNos'])->name('site.sobrenos');
Route::get('/login', [])->name('site.login');

Route::prefix('/app')->group(function() {
    Route::get('/clientes', [])->name('app.clientes');
    Route::get('/fornecedores', [FornecedorController::class, 'index'])->name('app.fornecedores');
    Route::get('/produtos', [])->name('app.produtos');
});

Route::get('/teste/{p1}/{p2}', [TesteController::class, 'teste'])->name('teste');

Route::fallback(function() : void {
    echo 'rota inexistente <a href="'.route('site.index').'">clique aqui</a>';
});