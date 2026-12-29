<?php

use App\Http\Controllers\CloneItController;
use Illuminate\Support\Facades\Route;

Route::get('/{path?}', [CloneItController::class, 'show'])->where('path', '.*');
