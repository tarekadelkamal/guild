<?php

use Illuminate\Support\Facades\Route;
use Modules\Lookup\Http\Controllers\LookupController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('lookups', LookupController::class)->names('lookup');
});
