<?php


use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;


Route::view('/books/create', 'books.create');
Route::view('/orders/create', 'orders.create');
Route::view('/orders/index', 'orders.index');


Route::get('/', [App\Http\Controllers\BookController::class, 'index']);
Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index']);


Route::get('/books/{book}', [App\Http\Controllers\BookController::class, 'show']);


Route::post('/books/create', [App\Http\Controllers\BookController::class, 'store']);
Route::post('/orders/create', [App\Http\Controllers\OrderController::class, 'store']);


Auth::routes();
