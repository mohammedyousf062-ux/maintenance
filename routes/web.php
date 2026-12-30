<?php

use App\Http\Controllers\CompletionController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [TaskController::class, 'index'])->name('dashboard');
    Route::resource('tasks', TaskController::class)->except(['index', 'show']);
    Route::post('/tasks/{task}/done', [CompletionController::class, 'store'])->name('tasks.done');
    Route::get('/tasks/{task}/history', [CompletionController::class, 'index'])->name('tasks.history');

    Route::get('/export/history', [ExportController::class, 'history'])->name('history.export');

    Route::get('/preferences', [PreferenceController::class, 'edit'])->name('preferences.edit');
    Route::post('/preferences', [PreferenceController::class, 'update'])->name('preferences.update');

    Route::post('/push/subscribe', [PreferenceController::class, 'subscribe'])->name('push.subscribe');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/household', [HouseholdController::class, 'show'])->name('household.show');
    Route::post('/household', [HouseholdController::class, 'store'])->name('household.store');
    Route::post('/household/join', [HouseholdController::class, 'join'])
        ->middleware('throttle:10,1')->name('household.join');
});

require __DIR__.'/auth.php';

Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['ar', 'en'], true), 404);
    session(['locale' => $locale]);
    if ($user = request()->user()) {
        $user->locale = $locale;
        $user->save();
    }

    return back();
})->name('lang');
