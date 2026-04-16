<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\DocumentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/create-job',[JobPostCOntroller::class, 'create'])->name('job-post');

     Route::get('/all-jobs',[JobPostCOntroller::class, 'index'])->name('job-posts.index');

    Route::post('/job-post',[JobPostCOntroller::class, 'store'])->name('job-posts.store');

    Route::get('/job-edit/{id}',[JobPostCOntroller::class, 'edit'])->name('job-posts.edit');

    Route::get('/job-delete',[JobPostCOntroller::class, 'destroy'])->name('job-posts.destroy');

});

Route::middleware(['auth', 'user_type'])->group(function () {
    Route::get('/addresses',[AddressController::class, 'index'])->name('address.index');
    Route::get('/addresses/create',[AddressController::class, 'create'])->name('addresses.create');
    Route::post('/addresses',[AddressController::class, 'store'])->name('addresses.store');
    Route::get('/addresses/{id}/edit',[AddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/addresses/{id}',[AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{id}',[AddressController::class, 'destroy'])->name('addresses.destroy');


    Route::get('/education',[EducationController::class, 'index'])->name('education.index');
    Route::get('/experiences',[ExperienceController::class, 'index'])->name('experience.index');
    Route::get('/skills',[SkillController::class, 'index'])->name('skill.index');
    Route::get('/trainings',[TrainingController::class, 'index'])->name('training.index');
    Route::get('/documents',[DocumentController::class, 'index'])->name('document.index');
});
require __DIR__.'/auth.php';
