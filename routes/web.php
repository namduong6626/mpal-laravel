<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemSaleController;

Route::get('/', fn() => redirect()->route('items.index'));
Route::resource('items', ItemSaleController::class)->except(['show']);