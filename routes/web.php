<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarisController;

// Show the inventory dashboard on the root URL so the view receives required data
Route::get('/', [InventarisController::class, 'index']);

// Resource routes for inventaris (index, create, store, etc.)
Route::resource('inventaris', InventarisController::class);
