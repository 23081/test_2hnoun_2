<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return \view('welcome');
});

/*
|--------------------------------------------------------------------------
| Routes pour le test (sans préfixe /api)
|--------------------------------------------------------------------------
| Ces routes pointent vers la même API CRUD Produits.
| NOTE: on exclut /products du CSRF dans VerifyCsrfToken.
*/
Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{product}', [ProductController::class, 'update']);
Route::delete('/products/{product}', [ProductController::class, 'destroy']);
