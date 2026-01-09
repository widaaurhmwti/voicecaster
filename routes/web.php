<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TTSController;
use App\Http\Controllers\STTController;
use App\Http\Controllers\RecordController;

// Redirect ke TTS
Route::get('/', fn() => redirect('/tts'));

// =======================
// TTS
// =======================
Route::get('/tts', [TTSController::class, 'index'])->name('tts.index');
Route::post('/tts/store', [TTSController::class, 'store'])->name('tts.store');

// =======================
// STT
// =======================
Route::get('/stt', [STTController::class, 'index'])->name('stt.index');
Route::post('/stt/store', [STTController::class, 'store'])->name('stt.store');

// =======================
// RECORDS (LIST, DETAIL, DELETE, RENAME)
// =======================
Route::get('records', [RecordController::class, 'index'])
    ->name('records.index');
Route::get('/record/{name}', [RecordController::class, 'show'])->name('records.show');
Route::delete('/record/{name}', [RecordController::class, 'destroy'])->name('record.destroy');
Route::delete('/record/ajax/{name}', [RecordController::class, 'destroyAjax'])->name('record.destroy.ajax'); // list
Route::post('/record/rename/{filename}', [RecordController::class, 'rename'])->name('records.rename');
Route::view('/about', 'about')->name('about');
