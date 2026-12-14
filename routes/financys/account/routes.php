<?php

declare(strict_types=1);

use App\Http\Controllers\Account\AccountGetController;
use App\Http\Controllers\Account\AccountHistoryGetController;
use App\Http\Controllers\Account\AccountListGetController;
use App\Http\Controllers\Account\AccountPostController;
use App\Http\Controllers\Account\AccountPutController;
use Illuminate\Support\Facades\Route;

Route::middleware('jwt.auth')->prefix('')->group(function () {
    Route::post('account', AccountPostController::class);
    Route::get('account', AccountListGetController::class);
    Route::get('account/{id}', AccountGetController::class);
    Route::get('account/{id}/history', AccountHistoryGetController::class);
    Route::put('account/{id}', AccountPutController::class);
});
