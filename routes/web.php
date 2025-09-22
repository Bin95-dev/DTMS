<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\IncomingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Auth;

// ======= Authentication =======

// Show login form
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Handle login
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');

// Show registration form
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');

// Handle registration form submission
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
// Handle logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Default route → Login page
Route::get('/', function () {
    return redirect()->route('login');
});


// // Authentication routes
// Auth::routes();

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('index');

// Route::get('/dashboard', function () {
//     return view('dashboard.index');
// })->name('index');
// Route::get('/', function () {
//     return view('layouts.master');
// });


Route::resource('employees', EmployeeController::class);
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');


Route::resource('documents', DocumentController::class);
// Route::get('/documents/create', [DocumentController::class, 'create'])->name('document.create');
// Route::post('/documents/add', [DocumentController::class, 'store'])->name('documents.store');
// Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
// Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])->name('documents.destroy');
Route::post('/documents/forward/{id}', [DocumentController::class, 'forward'])->name('documents.forward');
//Route::get('/documents/{id}/print', [DocumentController::class, 'printBarcode'])->name('document.print_barcode');
Route::get('/get-data/{id}', [DocumentController::class, 'getData']);

Route::resource('incoming', IncomingController::class);
Route::get('/incoming/create', [IncomingController::class, 'create'])->name('incoming.create');
Route::post('/incoming/add', [IncomingController::class, 'store'])->name('incoming.store');
Route::get('/incoming', [IncomingController::class, 'index'])->name('incoming.index');
Route::delete('/incoming/{id}', [IncomingController::class, 'destroy'])->name('incoming.destroy');
Route::get('/incoming/forward/{id}', [IncomingController::class, 'forward'])->name('incoming.forward');