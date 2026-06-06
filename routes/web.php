<?php

use App\Http\Controllers\DashboardController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', \App\Livewire\Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('projects', [\App\Http\Controllers\ProjectController::class, 'index'])
        ->name('projects.index');
    Route::get('projects/create', [\App\Http\Controllers\ProjectController::class, 'create'])
        ->name('projects.create');
    Route::post('projects', [\App\Http\Controllers\ProjectController::class, 'store'])
        ->name('projects.store');

    Route::get('team/invites', [\App\Http\Controllers\TeamInviteController::class, 'index'])
        ->name('team.invites.index');
    Route::get('team/invite', [\App\Http\Controllers\TeamInviteController::class, 'create'])
        ->name('team.invite');
    Route::post('team/invite', [\App\Http\Controllers\TeamInviteController::class, 'store'])
        ->name('team.invite.store');

    Route::get('dashboard/activity', [DashboardController::class, 'activity'])
        ->name('dashboard.activity');
    Route::get('dashboard/share', [DashboardController::class, 'share'])
        ->name('dashboard.share');
    Route::get('dashboard/export', [DashboardController::class, 'export'])
        ->name('dashboard.export');
});

require __DIR__ . '/auth.php';
