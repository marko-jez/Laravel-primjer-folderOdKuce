<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CheckAgeController;
use App\Http\Controllers\MiddlewareController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\WelcomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/order', [OrderController::class, 'store']);

//vježbe rutiranja
Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('/routes', [RouteController::class, 'get']);
    Route::post('/routes', [RouteController::class, 'post'])->name('postR');
});

Route::get('/params/{id}', [RouteController::class, 'getParams']);

Route::get('/neoparam/{neobavezniParametar?}', [RouteController::class, 'getNeoParams']);

//zadatak rute
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('/zadatak', [RouteController::class, 'getZadatak']);
    Route::post('/zadatak', [RouteController::class, 'postZadatak'])->name('zadano');
});


//vjezba Middleware
Route::get('/middle', [MiddlewareController::class, 'get'])->middleware('is.authenticated');

//zadatak middleware
Route::get('/godine', [CheckAgeController::class, 'checkAge'])->middleware('is.18');

//implementacija resursnog kontrolera
Route::resource('books', BookController::class);

Route::get('/welcome', [WelcomeController::class, 'index']);
Route::get('/welcome/edit', [WelcomeController::class, 'show']);
Route::get('/welcome/create', [WelcomeController::class, 'create']);
Route::post('/welcome/store', [WelcomeController::class, 'store']);

Route::get('/pocetna', [WelcomeController::class, 'pocetna']);
Route::get('/onama', [WelcomeController::class, 'onama']);
Route::get('/kontakt', [WelcomeController::class, 'kontakt']);

//zadatak
Route::get('/vjezba1', [WelcomeController::class, 'vjezba1'])->name('vjezba1');
Route::get('/vjezba2', [WelcomeController::class, 'vjezba2'])->name('vjezba2');
Route::get('/vjezba3', [WelcomeController::class, 'vjezba3'])->name('vjezba3');

Route::get('/login', [WelcomeController::class, 'login']);
Route::post('/logout', [WelcomeController::class, 'logout']);
Route::post('/process', [WelcomeController::class, 'process']);


Route::get('/posts/create', [PostController::class, 'create']);
Route::post('/posts/store', [PostController::class, 'store']);
Route::get('/posts/index', [PostController::class, 'index']);
Route::get('/posts/new', [PostController::class, 'new']);
Route::post('/posts/add', [PostController::class, 'add']);
Route::post('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::get('/prijava', [WelcomeController::class, 'prijava']);
Route::post('/obrada', [WelcomeController::class, 'obrada']);
Route::post('/odjava', [WelcomeController::class, 'odjava']);