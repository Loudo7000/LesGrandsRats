<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\CommandesController;
use App\Http\Controllers\CampagnesController;
use App\Http\Controllers\ItemCommandesController;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\CouleursController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
| rat
*/

Route::get('/', function () {
    return view('welcome');
});
