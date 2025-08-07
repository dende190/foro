<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');
(
    Route
    ::get('questions', [QuestionController::class, 'index'])
    ->name('questions.list')
);
(
    Route
    ::get('questions/{question}', [QuestionController::class, 'show'])
    ->name('question.show')
);
(
    Route
    ::get('question/create', [QuestionController::class, 'showCreateForm'])
    ->name('question.showCreateForm')
    ->middleware('auth')
);
(
    Route
    ::post('question', [QuestionController::class, 'create'])
    ->name('question.create')
    ->middleware('auth')
);
(
    Route
    ::get(
        'question/{question}/edit',
        [QuestionController::class, 'showUpdateForm']
    )
    ->name('question.showUpdateForm')
    ->middleware('auth')
);
(
    Route
    ::put('question/{question}', [QuestionController::class, 'update'])
    ->name('question.update')
    ->middleware('auth', 'can:update,question')
);

(
    Route
    ::delete('question/{question}', [QuestionController::class, 'deletes'])
    ->name('question.deletes')
    ->middleware('auth', 'can:delete,question')
);

(
    Route
    ::post('answers/{question}', [AnswerController::class, 'create'])
    ->name('answer.create')
    ->middleware('auth')
);


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
