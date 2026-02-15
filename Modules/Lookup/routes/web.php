<?php

use Illuminate\Support\Facades\Route;
use Modules\Lookup\Http\Controllers\LookupController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('lookups', LookupController::class)->names('lookup');
});
