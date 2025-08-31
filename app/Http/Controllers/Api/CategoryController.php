<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeedbackCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = FeedbackCategory::all();

        return response()->json([
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:feedback_categories,name',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        $category = FeedbackCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'color' => $request->color,
        ]);

        return response()->json([
            'message' => 'Category created successfully',
            'category' => $category,
        ], 201);
    }

    public function update(Request $request, FeedbackCategory $category): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:feedback_categories,name,' . $category->id,
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'color' => $request->color,
        ]);

        return response()->json([
            'message' => 'Category updated successfully',
            'category' => $category,
        ]);
    }

    public function destroy(FeedbackCategory $category): JsonResponse
    {
        // Check if category has associated feedback
        if ($category->feedbackItems()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete category that has associated feedback items',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully',
        ]);
    }
}
