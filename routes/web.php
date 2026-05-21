<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Redirección inicial al Login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Dashboard Principal (CORREGIDO: Ahora pasa por el Controlador para cargar los Blogs)
Route::get('/dashboard', [CourseController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. Rutas protegidas por Autenticación
Route::middleware('auth')->group(function () {
    
    // --- Perfil de Usuario ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/toggle-role', [CourseController::class, 'toggleRole'])->name('profile.toggle_role');

    // --- Marketplace y Cursos ---
    Route::get('/marketplace', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/course/{id}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('/course/{id}/purchase', [CourseController::class, 'purchase'])->name('courses.purchase');
    Route::get('/my-courses', [CourseController::class, 'myCourses'])->name('courses.my_courses');

    // --- Progreso y Certificación (Funcionalidad Wow) ---
    Route::post('/course/{id}/complete', [CourseController::class, 'completeLesson'])->name('courses.complete');
    Route::get('/course/{id}/certificate', [CourseController::class, 'viewCertificate'])->name('courses.certificate');

    // --- Gestión de Reseñas ---
    Route::post('/course/{id}/review', [CourseController::class, 'storeReview'])->name('courses.review');

    // --- Panel de Profesor (Creación de contenido) ---
    Route::get('/create-course', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/create-course', [CourseController::class, 'store'])->name('courses.store');

    // --- Sistema de Billetera (Simulación) ---
    Route::post('/wallet/recharge', [CourseController::class, 'recharge'])->name('wallet.recharge');
});

// 4. Rutas de Autenticación de Laravel Breeze
require __DIR__.'/auth.php';