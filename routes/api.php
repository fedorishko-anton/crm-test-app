<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InventoryController;

Route::apiResource('order', OrderController::class);
Route::get('inventory/{inventory:sku}/movements', [InventoryController::class, 'movements']);
