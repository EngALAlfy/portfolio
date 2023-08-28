<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/projects', [ProjectController::class, "ajax"]);
Route::get('/projects/{project:slug}', [ProjectController::class, "ajaxShow"]);
Route::get('/info', [InfoController::class, "ajax"]);
Route::get('/skills', [SkillController::class, "ajax"]);
Route::get('/pages', [PageController::class, "ajax"]);

Route::post('/contacts', [ContactController::class, "store"]);
