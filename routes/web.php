<?php

use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/{guestName?}', [InvitationController::class, 'index'])->name('home');

// Invitation routes
Route::prefix('/invitation/{id}')->group(function () {
    Route::get('/', [InvitationController::class, 'show'])->name('invitation.show');
    Route::get('/event', [InvitationController::class, 'event'])->name('invitation.event');
    Route::get('/rsvp', [InvitationController::class, 'rsvp'])->name('invitation.rsvp');
    Route::get('/map', [InvitationController::class, 'map'])->name('invitation.map');
    Route::get('/gift', [InvitationController::class, 'gift'])->name('invitation.gift');
    Route::get('/thank', [InvitationController::class, 'thank'])->name('invitation.thank');
});

Route::post('/rsvp', [InvitationController::class, 'store'])->name('rsvp.store');
