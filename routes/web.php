<?php

use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'index'])->name('home');
Route::get('/invitation/{id}', [InvitationController::class, 'show'])->name('invitation.show');
Route::post('/rsvp', [InvitationController::class, 'store'])->name('rsvp.store');

