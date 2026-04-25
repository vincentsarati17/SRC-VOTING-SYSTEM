<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\ElectionController;
use App\Http\Controllers\Admin\LiveMonitoringController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', function () {
    return view('admin.login');
});

Route::post('/admin/login', function () {
    // In a real application, you would perform authentication here
    return redirect('/admin/dashboard');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::resource('/admin/election', ElectionController::class, ['as' => 'admin']);

Route::resource('/admin/candidate', CandidateController::class, ['as' => 'admin']);

Route::get('/admin/voter', [VoterController::class, 'index'])->name('admin.voter');
Route::post('/admin/voter', [VoterController::class, 'store'])->name('admin.voter.store');
Route::post('/admin/voter/import', [VoterController::class, 'import'])->name('admin.voter.import');
Route::put('/admin/voter/{voter}', [VoterController::class, 'update'])->name('admin.voter.update');
Route::delete('/admin/voter/{voter}', [VoterController::class, 'destroy'])->name('admin.voter.destroy');
Route::put('/admin/voter/{voter}/block', [VoterController::class, 'block'])->name('admin.voter.block');
Route::put('/admin/voter/{voter}/unblock', [VoterController::class, 'unblock'])->name('admin.voter.unblock');
Route::get('/admin/voter/export', [VoterController::class, 'export'])->name('admin.voter.export');


Route::get('/admin/live-monitoring', [LiveMonitoringController::class, 'index'])->name('admin.live-monitoring');
Route::get('/admin/live-monitoring/data', [LiveMonitoringController::class, 'data'])->name('admin.live-monitoring.data');

Route::get('/admin/live-results', [LiveMonitoringController::class, 'results'])->name('admin.live-results');

Route::get('/admin/announcement', [AnnouncementController::class, 'index'])->name('admin.announcement');

Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');

Route::get('student/login', [StudentLoginController::class, 'create'])->name('student.login');
Route::post('student/login', [StudentLoginController::class, 'store']);
Route::post('student/logout', [StudentLoginController::class, 'destroy'])->name('student.logout');


Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard')->middleware('auth:student');
