<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;
use PhpParser\Lexer\TokenEmulator\ReadonlyTokenEmulator;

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



Route::get('/templates/create', [TemplateController::class, 'createTemplate'])->middleware('auth')->name('templates.create');
Route::post('/templates/store', [TemplateController::class, 'store'])->middleware('auth')->name('templates.store');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->middleware('auth')->name('students.store');

Route::get('/', function () {
    return view('welcome');
});
Route::get('/regester',function(){

     return view('auth.register');
});
Route::get('/template',function(){
 
     return view('Certificate.template');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
