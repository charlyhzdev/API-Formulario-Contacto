<?php

use App\Http\Controllers\ClubController;
use Illuminate\Support\Facades\Route;

Route::apiResource('clubs', ClubController::class);
