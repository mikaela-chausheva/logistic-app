<?php
namespace App\Http\Controllers;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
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
// Route::get('/register', [AuthController::class, 'register'])->name('register');
// Route::post('/register', [AuthController::class, 'registerPost'])->name('register');
// Route::resource('package', PackageController::class);
// Route::resource('users', UserController::class)->middleware('can:employee');
Route::get('dashboard', [HomeController::class, 'dashboard'])->middleware('auth');

// Sign Up
Route::get('register', [RegisterController::class, 'register'])->name('register');
 Route::post('register', [RegisterController::class, 'registerPost']);

 //Login and Logout
Route::get('login', [LoginController::class,'login'])->name('login');
Route::post('login', [LoginController::class, 'loginPost']);
Route::get('logout', [LoginController::class, 'signOut']);

// Create Package
Route::get('create',[PackageController::class,'create'])->name('create')->middleware('can:admin');
Route::post('create', [PackageController::class, 'createPost']);

// Read Package
Route::get('allpackages',[PackageController::class,'showAllPackages'])->name('allpackages')->middleware('auth');
 Route::get('package/{id}', [PackageController::class, 'showPackage']);
// Read My Pcakages
Route::get('mypackages',[PackageController::class,'showMyPackages'])->name('mypackages')->middleware('auth');

 //SearchByStatusID
Route::get('search', [PackageController::class, 'search']);

// Update Package
Route::get('edit/{id}',[PackageController::class,'edit'])->middleware('auth');
// Route::get('edit/{id}',[PackageController::class,'edit'])->name('edit')->middleware('auth');
Route::put('edit/{id}',[PackageController::class,'update'])->name('edit');
// Route::post('edittest/{id}',[PackageController::class,'updateTwo']);

// Test
Route::get('myprofile', [UserController::class, 'myProfile']);
Route::get('aboutus', [PackageController::class, 'aboutus']);
