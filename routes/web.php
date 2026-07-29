<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\BenefitDetailController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ChannelController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/benefits', [BenefitController::class, 'index'])
    ->name('benefits.index');
    Route::get('/assessment/unemployment/{step?}', [AssessmentController::class, 'show'])
    ->whereNumber('step')
    ->name('assessment.show');

Route::post('/assessment/unemployment/{step}', [AssessmentController::class, 'store'])
    ->whereNumber('step')
    ->name('assessment.store');

Route::get('/assessment/unemployment-complete', [AssessmentController::class, 'complete'])
    ->name('assessment.complete');

Route::get('/assessment/unemployment-restart', [AssessmentController::class, 'restart'])
    ->name('assessment.restart');
    Route::get(
    '/benefits/unemployment',
    [BenefitDetailController::class, 'show']
)->name('benefits.unemployment.detail');
Route::get(
    '/benefits/unemployment/documents',
    [DocumentController::class, 'index']
)->name('benefits.unemployment.documents');
Route::get(
    '/benefits/unemployment/channels',
    [ChannelController::class, 'index']
)->name('benefits.unemployment.channels');