<?php

use App\Http\Controllers\NoiseAnalysisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NoiseAnalysisController::class, 'analyze'])->name('analyze.home');
Route::get('/analyze', [NoiseAnalysisController::class, 'analyze'])->name('analyze');
Route::post('/analyze', [NoiseAnalysisController::class, 'processAnalyze'])->name('analyze.process');
Route::get('/compare', [NoiseAnalysisController::class, 'compare'])->name('compare');
Route::post('/compare', [NoiseAnalysisController::class, 'processCompare'])->name('compare.process');
Route::post('/export/report', [NoiseAnalysisController::class, 'exportReport'])->name('export.report');
