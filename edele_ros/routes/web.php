<?php

use App\Http\Controllers\HorseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SickLeaveController;
use \App\Http\Controllers\StatisticController;

Route::get('/', function () {
    return view('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//horses list for everyone, even not logged in
Route::get('horses', [HorseController::class, 'index'])->name('horses.index');

//only instructors can access this
Route::middleware(['auth', 'instructor'])->group(function () {
    //sickCalls
    Route::post('sick-leaves/sick', [SickLeaveController::class, 'markAsSick'])->name('sick-leaves.markAsSick');
    Route::post('sick-leaves/present', [SickLeaveController::class, 'markAsPresent'])->name('sick-leaves.markAsPresent');;
    //lessons
    Route::post('/lessons/{lesson}/cancel', [LessonController::class, 'cancel'])->name('lessons.cancel');
    Route::post('/lessons/{lesson}/unCancel', [LessonController::class, 'unCancel'])->name('lessons.unCancel');

});

//only owner can access this
Route::middleware(['auth', 'owner'])->group(function () {
    //users
    Route::resource('users', UserController::class)->except(['show']);
    //statistics
    Route::resource('statistics', StatisticController::class)->only(['index']);
});

//only owner and instructors can access this
Route::middleware(['auth', 'instructor_or_owner'])->group(function () {
    //results
    Route::resource('results', ResultController::class)->except(['show']);
    //lessons except show (which is public for logged in users)
    Route::resource('lessons', LessonController::class)->except(['show']);
});

//everyone who is logged in can access this
Route::middleware(['auth'])->group(function () {
    //profile: user.show
    Route::get('/profile', [UserController::class, 'show'])->name('user.show');

    Route::resource('managers', ManagerController::class);
    Route::resource('horses', HorseController::class)->except(['index']);
    Route::resource('announcements',AnnouncementsController::class);
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
    //lessons
    Route::resource('lessons', LessonController::class)->only('show');
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
    Route::post('/lessons/{lesson}/join', [LessonController::class, 'join'])->name('lessons.join');
    Route::post('/lessons/{lesson}/leave', [LessonController::class, 'leave'])->name('lessons.leave');
    //comments
    Route::post('/lessons/{lesson}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
