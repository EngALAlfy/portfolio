<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CVController;
use App\Http\Controllers\LogViewerController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// artisan commands
Route::get('/linkstorage', function () {
    return Artisan::call('storage:link');
});

Route::get('/clearcache', function () {
    return Artisan::call('cache:clear');
});


Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


Route::redirect("/home" , "/");
Route::get("/" , [CVController::class , 'home'])->name('home');
Route::middleware('auth')->prefix("/admin")->as('admin.')->group(function(){

    // error log viewer system
    Route::get('/error-viewer', [LogViewerController::class , 'getAllLogErrors'])->name('error-viewer.index');

    Route::prefix("/CVs")->as('cvs.')->group(function(){
        Route::get('/', [CVController::class, 'index'])->name('index');
        Route::get('/create', [CVController::class, 'create'])->name('create');
        Route::post('/store', [CVController::class, 'store'])->name('store');
        Route::get('/{cV}/edit', [CVController::class, 'edit'])->name('edit');
        Route::post('/{cV}/update', [CVController::class, 'update'])->name('update');
        Route::get('/{cV}/delete', [CVController::class, 'destroy'])->name('destroy');
    });

    Route::prefix("/projects")->as('projects.')->group(function(){
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::post('/{project}/update', [ProjectController::class, 'update'])->name('update');
        Route::get('/{project}/delete', [ProjectController::class, 'destroy'])->name('destroy');
    });

    Route::prefix("/educations")->as('educations.')->group(function(){
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::post('/{project}/update', [ProjectController::class, 'update'])->name('update');
        Route::get('/{project}/delete', [ProjectController::class, 'destroy'])->name('destroy');
    });
Route::prefix("/works")->as('works.')->group(function(){
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::post('/{project}/update', [ProjectController::class, 'update'])->name('update');
        Route::get('/{project}/delete', [ProjectController::class, 'destroy'])->name('destroy');
    });
Route::prefix("/skills")->as('skills.')->group(function(){
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::post('/{project}/update', [ProjectController::class, 'update'])->name('update');
        Route::get('/{project}/delete', [ProjectController::class, 'destroy'])->name('destroy');
    });
Route::prefix("/languages")->as('languages.')->group(function(){
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::post('/{project}/update', [ProjectController::class, 'update'])->name('update');
        Route::get('/{project}/delete', [ProjectController::class, 'destroy'])->name('destroy');
    });

    Route::prefix("/users")->as('users.')->group(function(){
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::post('/{project}/update', [ProjectController::class, 'update'])->name('update');
        Route::get('/{project}/delete', [ProjectController::class, 'destroy'])->name('destroy');
    });

    Route::prefix("/pages")->as('pages.')->group(function(){
        Route::get('/', [PageController::class, 'index'])->name('index');
        Route::get('/create', [PageController::class, 'create'])->name('create');
        Route::post('/store', [PageController::class, 'store'])->name('store');
        Route::get('/{page}/edit', [PageController::class, 'edit'])->name('edit');
        Route::post('/{page}/update', [PageController::class, 'update'])->name('update');
        Route::get('/{page}/delete', [PageController::class, 'destroy'])->name('destroy');
    });

    // 404 of the admin only
    Route::any('/{path}' , function($path){
        return view('errors.admin-404');
    });

});


Route::get("/{cV:slug}" , [CVController::class , 'show']);
Route::get("/{cV:slug}/projects" , [ProjectController::class , 'index']);
Route::get("/{cV:slug}/projects/{project:slug}" , [ProjectController::class , 'show']);

