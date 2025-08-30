<?php

use App\Http\Controllers\activityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [AuthController::class, 'index'])->name('welcome');


//Auth
Route::get('/login', [AuthController::class, 'loginForm'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login']);

//Admin
Route::get('/admin', [AuthController::class, 'admin'])->name('admin.admin')->middleware('auth');

//news
Route::get('/manage-news', [NewsController::class, 'index'])->name('manage-news.index');
Route::get('/create-news', [NewsController::class, 'create'])->name('manage-news.create');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
Route::get('/manage-news/{news}/edit', [NewsController::class, 'edit'])->name('manage-news.edit');
Route::post('/manage-news', [NewsController::class, 'store'])->name('manage-news.store');
Route::put('/manage-news/{news}', [NewsController::class, 'update'])->name('manage-news.update');
Route::delete('/manage-news/{news}', [NewsController::class, 'destroy'])->name('manage-news.destroy');

//activity
Route::get('/manage-activity', [ActivityController::class, 'index'])->name('manage-activity.index');
Route::get('/activity/{activity}', [ActivityController::class, 'show'])->name('activity.show');
Route::get('/create-activity', [ActivityController::class, 'create'])->name('manage-activity.create');
Route::get('/manage-activity/{activity}/edit', [ActivityController::class, 'edit'])->name('manage-activity.edit');
Route::post('/manage-activity', [ActivityController::class, 'store'])->name('manage-activity.store');
Route::put('/manage-activity/{activity}', [ActivityController::class, 'update'])->name('manage-activity.update');
Route::delete('/manage-activity/{activity}', [ActivityController::class, 'destroy'])->name('manage-activity.destroy');

Route::post('/contacts', [ContactController::class, 'store'])->name('contact.store');
Route::get('/manage-contact', [ContactController::class, 'index'])->name('manage-contact.index');
Route::post('/manage-contact/{id}/reply', [ContactController::class, 'reply'])->name('manage.reply.send');

Route::get('/activity', [ActivityController::class, 'activity'])->name('activity');
Route::get('/news', [NewsController::class, 'news'])->name('news');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


