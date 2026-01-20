<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConversionController;
use App\Http\Controllers\SupportController;

Route::get('/', [ConversionController::class, 'index'])->name('home');
Route::post('/convert', [ConversionController::class, 'convert'])->name('convert');
Route::get('/share/{share_id}', [ConversionController::class, 'share'])->name('share');

Route::get('/report-problem', [SupportController::class, 'show'])->name('report.show');
Route::post('/report-problem', [SupportController::class, 'submit'])->name('report.submit');

Route::get('/how-it-works', function () {
    return view('pages.how-it-works');
})->name('how-it-works');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');
