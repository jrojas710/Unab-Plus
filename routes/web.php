<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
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

use App\Http\Controllers\CourseController;

Route::middleware(['auth'])->group(function () {
    Route::get('/marketplace', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/course/{id}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('/course/{id}/purchase', [CourseController::class, 'purchase'])->name('courses.purchase');
});

Route::get('/my-courses', [CourseController::class, 'myCourses'])->name('courses.my_courses');

Route::get('/create-course', [CourseController::class, 'create'])->name('courses.create');
Route::post('/create-course', [CourseController::class, 'store'])->name('courses.store');

Route::post('/wallet/recharge', [CourseController::class, 'recharge'])->name('wallet.recharge');

Route::post('/profile/toggle-role', [App\Http\Controllers\CourseController::class, 'toggleRole'])->name('profile.toggle_role');

Route::post('/course/{id}/review', [CourseController::class, 'storeReview'])->name('courses.review');