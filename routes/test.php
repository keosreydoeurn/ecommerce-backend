<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;

Route::get('/test-cart', function () {
    try {
        \ = auth()->user();
        if (!\) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }
        \ = \App\Models\Cart::with('items.product')
            ->where('user_id', \->id)
            ->first();
        return response()->json([
            'user' => \->id,
            'cart' => \,
            'message' => 'Test successful'
        ]);
    } catch (\Exception \) {
        return response()->json([
            'error' => \->getMessage(),
            'trace' => \->getTraceAsString()
        ], 500);
    }
})->middleware('auth:sanctum');

