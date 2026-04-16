<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function (): View {
    return view('welcome');
});

// Basic route
Route::get('/students', function (): string {
    return 'Students data...';
});

// Redirect route
Route::redirect('/redirect', '/students');

// Named route
Route::get('/students/create', function (): string {
    return 'Create student data';
})->name('students.create');

// Route with parameter
Route::get('/students/{id}', function ($id): string {
    return 'Student ID: ' . $id;
});

Route::prefix('students')->group(function(){
    Route::get('/', [StudentController::class, 'index']);
    Route::get('create', [StudentController::class, 'create'])->name('students.create');
    Route::get('/{id}', [StudentController::class, 'show']);
});