<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketTransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get(
        '/login',
        [AuthController::class, 'showLogin']
    )->name('login');

    Route::post(
        '/login',
        [AuthController::class, 'login']
    )->name('login.authenticate');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
     * Default page.
     */
    Route::get('/', function () {
        return redirect()->route('tickets.dashboard');
    });

    /*
     * Dashboard.
     */
    Route::get(
        '/dashboard',
        [TicketTransactionController::class, 'index']
    )->name('tickets.dashboard');

    /*
     * Purchase form.
     */
    Route::get(
        '/tickets/create',
        [TicketTransactionController::class, 'create']
    )->name('tickets.create');

    /*
     * Store transaction.
     */
    Route::post(
        '/tickets',
        [TicketTransactionController::class, 'store']
    )->name('tickets.store');

    /*
     * Edit transaction.
     */
    Route::get(
        '/tickets/{ticket}/edit',
        [TicketTransactionController::class, 'edit']
    )->name('tickets.edit');

    /*
     * Update transaction.
     */
    Route::put(
        '/tickets/{ticket}',
        [TicketTransactionController::class, 'update']
    )->name('tickets.update');

    /*
     * Delete transaction.
     */
    Route::delete(
        '/tickets/{ticket}',
        [TicketTransactionController::class, 'destroy']
    )->name('tickets.destroy');

    /*
     * Logout.
     */
    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    )->name('logout');
});