<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use StollStack\Feature\Teams\Http\Controllers\TeamController;
use StollStack\Feature\Teams\Http\Controllers\TeamMemberController;
use StollStack\Feature\Teams\TeamsFeature;

Route::get('/teams/invitations/{invitation}/accept', [TeamController::class, 'acceptInvitation'])
    ->name('teams.invitations.accept')
    ->middleware('signed');

Route::middleware(TeamsFeature::authMiddleware())->group(function () {
    Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
});

Route::middleware(TeamsFeature::getMiddleware())->group(function () {
    Route::prefix('teams')->name('teams.')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('index');
        Route::get('/{team}', [TeamController::class, 'show'])->name('show')->middleware('team.access');
        Route::put('/{team}', [TeamController::class, 'update'])->name('update')->middleware('team.access');
        Route::delete('/{team}', [TeamController::class, 'destroy'])->name('destroy')->middleware('team.access');
        Route::post('/{team}/switch', [TeamController::class, 'switch'])->name('switch');
        Route::post('/{team}/leave', [TeamController::class, 'leave'])->name('leave');
    });

    Route::prefix('members')->name('members.')->group(function () {
        Route::get('/', [TeamMemberController::class, 'index'])->name('index');
        Route::get('/create', [TeamMemberController::class, 'create'])->name('create');
        Route::post('/', [TeamMemberController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [TeamMemberController::class, 'edit'])->name('edit')->middleware('member.team');
        Route::put('/{user}', [TeamMemberController::class, 'update'])->name('update')->middleware('member.team');
        Route::delete('/{user}', [TeamMemberController::class, 'destroy'])->name('destroy')->middleware('member.team');
        Route::delete('/invitations/{invitation}', [TeamMemberController::class, 'cancelInvitation'])->name('invitations.cancel')->middleware('resource.team');
        Route::post('/invitations/{invitation}/resend', [TeamMemberController::class, 'resendTeamInvitation'])->name('invitations.resend')->middleware('resource.team');
    });
});
