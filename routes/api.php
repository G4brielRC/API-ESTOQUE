<?php

use App\Http\Controllers\EstoqueController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['sucesso' => true]);
});

Route::get('/estoque', [EstoqueController::class, 'index']);
Route::get('/estoque/{codigo}', [EstoqueController::class, 'show']);

Route::post('/estoque', [EstoqueController::class, 'store']);
Route::put('/estoque/{id}', [EstoqueController::class, 'update']);
Route::delete('/estoque/{id}', [EstoqueController::class, 'destroy']);
