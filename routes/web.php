<?php

use App\Http\Controllers\ClassController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('participants', ParticipantController::class);
Route::resource('classes', ClassController::class)->parameters(['classes' => 'class']);

// Registration routes
Route::resource('registrations', RegistrationController::class)->except(['edit', 'update']);
Route::get('participants/{participant}/classes', [RegistrationController::class, 'participantClasses'])->name('participants.classes');
Route::get('classes/{class}/participants', [RegistrationController::class, 'classParticipants'])->name('classes.participants');
