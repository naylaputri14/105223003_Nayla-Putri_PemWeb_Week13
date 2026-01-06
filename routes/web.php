<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Models\Item;

Route::get('/', function () {
    $items = Item::all();
    return view('home', compact('items'));
});

Route::post('/borrow/{item}', [LoanController::class, 'borrow']);
Route::post('/return/{loan}', [LoanController::class, 'return']);
