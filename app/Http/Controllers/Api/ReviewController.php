<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index($productId)
    {
        try {
            $reviews = Review::with('user')
                ->where('product_id', $productId)
                ->orderBy('created_at', 'desc')
                ->get();

            $response = response()->json($reviews);
            $content = $response->getContent();
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            $response->setContent($content);

            return $response;
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Server error', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request, $productId)
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Please login first'], 401);
        }

        try {
            $request->validate([
                'comment' => 'required|string|min:3',
                'rating' => 'sometimes|integer|min:1|max:5'
            ]);

            $review = Review::create([
                'user_id' => $request->user()->id,
                'product_id' => $productId,
                'comment' => $request->comment,
                'rating' => $request->rating ?? 5
            ]);

            $response = response()->json($review, 201);
            $content = $response->getContent();
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            $response->setContent($content);

            return $response;
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Server error', 'error' => $e->getMessage()], 500);
        }
    }
}
