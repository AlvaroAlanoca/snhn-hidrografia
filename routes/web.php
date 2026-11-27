<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentPreviewController;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/snhn/documentos/{document}/preview', [DocumentPreviewController::class, 'show'])
        ->name('snhn.documents.preview');

    Route::get('/snhn/documentos/{document}/download', [DocumentPreviewController::class, 'download'])
        ->name('snhn.documents.download');
});
