<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ControlController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Control\ParticipantController;

/*
|--------------------------------------------------------------------------
| ROUTE PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'index'])
    ->name('public.home');

Route::get('/activities/{activity}/quizzes', [PublicController::class, 'quizzes'])
    ->name('public.quizzes');

Route::post('/verify', [PublicController::class, 'verify'])
    ->name('public.verify');

Route::get('/quiz/{quiz}', [PublicController::class, 'take'])
    ->name('public.take');

Route::get('/quiz/{quiz}/retry', [PublicController::class, 'retry'])
    ->name('public.retry');

Route::post('/quiz/{quiz}/submit', [PublicController::class, 'submit'])
    ->name('public.submit');

Route::get('/result/{attempt}', [PublicController::class, 'result'])
    ->name('public.result');


/*
|--------------------------------------------------------------------------
| ROUTE ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        // LOGIN ADMIN
        Route::get('/login', [AdminController::class, 'login'])
            ->name('login');

        Route::post('/login', [AdminController::class, 'authenticate'])
            ->name('authenticate');

        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('logout');

        Route::middleware('admin.auth')->group(function () {

            // DASHBOARD
            Route::get('/', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            // MANAJEMEN KEGIATAN
            Route::get('/kegiatan', [AdminController::class, 'activities'])
                ->name('activities');

            Route::post('/kegiatan', [AdminController::class, 'storeActivity'])
                ->name('activity.store');

            Route::put('/kegiatan/{activity}', [AdminController::class, 'updateActivity'])
                ->name('activity.update');

            Route::delete('/kegiatan/{activity}', [AdminController::class, 'deleteActivity'])
                ->name('activity.delete');

            // MANAJEMEN KUIS ADMIN
            Route::get('/quizzes', [AdminController::class, 'quizzes'])
                ->name('quizzes.index');

            Route::post('/quizzes', [AdminController::class, 'storeQuiz'])
                ->name('quizzes.store');

            Route::put('/quizzes/{quiz}', [AdminController::class, 'updateQuiz'])
                ->name('quizzes.update');

            Route::delete('/quizzes/{quiz}', [AdminController::class, 'deleteQuiz'])
                ->name('quizzes.delete');

        });
    });


/*
|--------------------------------------------------------------------------
| ROUTE CONTROL CENTER
|--------------------------------------------------------------------------
*/

Route::prefix('control')
    ->name('control.')
    ->group(function () {

        // LOGIN CONTROL CENTER
        Route::get('/login', [ControlController::class, 'login'])
            ->name('login');

        Route::post('/login', [ControlController::class, 'authenticate'])
            ->name('authenticate');

        Route::post('/logout', [ControlController::class, 'logout'])
            ->name('logout');

        Route::middleware('control.auth')->group(function () {

            // DASHBOARD
            Route::get('/', [ControlController::class, 'dashboard'])
                ->name('dashboard');

            // MANAJEMEN PESERTA
            Route::get('/participants', [ParticipantController::class, 'index'])
                ->name('participants.index');

            Route::post('/participants', [ParticipantController::class, 'store'])
                ->name('participants.store');

            Route::put('/participants/{participant}', [ParticipantController::class, 'update'])
                ->name('participants.update');

            Route::patch('/participants/{participant}/toggle', [ParticipantController::class, 'toggleStatus'])
                ->name('participants.toggle');

            Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
                ->name('participants.destroy');

            // CRUD KUIS
            Route::get('/kuis/create', [QuizController::class, 'create'])
                ->name('quiz.create');

            Route::post('/kuis', [QuizController::class, 'store'])
                ->name('quiz.store');

            Route::get('/kuis/{quiz}/edit', [QuizController::class, 'edit'])
                ->name('quiz.edit');

            Route::put('/kuis/{quiz}', [QuizController::class, 'update'])
                ->name('quiz.update');

            // MANAJEMEN SOAL
            Route::get('/kuis/{quiz}/soal', [QuizController::class, 'questions'])
                ->name('quiz.questions');

            Route::post('/kuis/{quiz}/soal', [QuizController::class, 'storeQuestion'])
                ->name('question.store');

            Route::delete('/soal/{question}', [QuizController::class, 'deleteQuestion'])
                ->name('question.delete');

            // REKAP NILAI
            Route::get('/rekap', [ControlController::class, 'results'])
                ->name('results');

            // EXPORT REKAP
            Route::get('/rekap/export', [ControlController::class, 'exportResults'])
                ->name('results.export');

        });
    });
