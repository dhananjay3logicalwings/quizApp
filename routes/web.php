<?php

use App\Livewire\QuizMaster;
use App\Livewire\CreateQuiz;
use App\Livewire\MyQuiz;
use App\Livewire\QuizTaking;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
   Route::get('/quizmaster', QuizMaster::class)->name('quizmaster');
   Route::get('/quizresult', MyQuiz::class)->name('quizresult');
   Route::get('/quiz/create', CreateQuiz::class)->name('quiz.create');
   Route::get('/quiz/take/{quiz}', QuizTaking::class)->name('quiz.take');
});
