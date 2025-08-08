<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyGroupController;
use App\Http\Controllers\FlashcardController;
use App\Http\Controllers\ChatController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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

    // Study Groups
    Route::resource('study-groups', StudyGroupController::class);
    Route::post('/study-groups/{studyGroup}/join', [StudyGroupController::class, 'join'])->name('study-groups.join');
    Route::delete('/study-groups/{studyGroup}/leave', [StudyGroupController::class, 'leave'])->name('study-groups.leave');

    // Flashcards
    Route::resource('flashcards', FlashcardController::class);

    // Chat
    Route::get('/study-groups/{studyGroup}/messages', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/study-groups/{studyGroup}/messages', [ChatController::class, 'store'])->name('chat.store');

    // Whiteboard
    Route::get('/whiteboard', function () {
        return view('whiteboard');
    })->name('whiteboard');
});

require __DIR__.'/auth.php';
