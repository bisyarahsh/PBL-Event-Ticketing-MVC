<?php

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

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;

// Login
Route::get('/', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);

// Event
Route::get('/event', [EventController::class, 'index']);
Route::get('/event/tambah', [EventController::class, 'create']);
Route::post('/event/simpan', [EventController::class, 'store']);

// Ticket
Route::get('/ticket', [TicketController::class, 'index']);
Route::get('/ticket/beli', [TicketController::class, 'create']);
Route::post('/ticket/simpan', [TicketController::class, 'store']);
