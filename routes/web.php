<?php

use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicNoteController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
});

Route::get('/s/{token}', [PublicNoteController::class, 'show'])
    ->middleware('signed')
    ->name('public.notes.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/notes/trash', [NoteController::class, 'trash'])->name('notes.trash');
    Route::post('/notes/{id}/restore', [NoteController::class, 'restore'])->name('notes.restore');
    Route::delete('/notes/{id}/force', [NoteController::class, 'forceDestroy'])->name('notes.force-destroy');
    Route::get('/notes/export-all', [NoteController::class, 'exportAll'])->name('notes.export-all');

    Route::resource('notes', NoteController::class);
    Route::post('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    Route::post('/notes/{note}/archive', [NoteController::class, 'toggleArchive'])->name('notes.archive');
    Route::post('/notes/{note}/star', [NoteController::class, 'toggleStar'])->name('notes.star');
    Route::get('/notes/{note}/export', [NoteController::class, 'exportMarkdown'])->name('notes.export');
    Route::post('/notes/{note}/share', [NoteController::class, 'createShareLink'])->name('notes.share');
    Route::delete('/notes/{note}/share', [NoteController::class, 'revokeShareLink'])->name('notes.share.revoke');
    Route::post('/notes/{note}/attachments', [NoteController::class, 'uploadAttachment'])->name('notes.attachments.store');
    Route::post('/notes/{note}/attachments/url', [NoteController::class, 'attachUrl'])->name('notes.attachments.url');
    Route::delete('/notes/{note}/attachments/{attachment}', [NoteController::class, 'deleteAttachment'])->name('notes.attachments.destroy');

    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('/api-tokens', [ApiTokenController::class, 'index'])->name('api-tokens.index');
    Route::post('/api-tokens', [ApiTokenController::class, 'store'])->name('api-tokens.store');
    Route::delete('/api-tokens/{id}', [ApiTokenController::class, 'destroy'])->name('api-tokens.destroy');

    Route::post('/theme/toggle', [ThemeController::class, 'toggle'])->name('theme.toggle');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
