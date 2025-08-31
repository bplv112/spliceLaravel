<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeedbackCategory;
use App\Models\FeedbackItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FeedbackController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = FeedbackItem::with(['user', 'category', 'comments.user'])
            ->orderBy('created_at', 'desc');

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $feedback = $query->paginate(10);

        return response()->json([
            'feedback' => $feedback,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:feedback_categories,id',
        ]);

        $feedback = FeedbackItem::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'user_id' => $request->user()->id,
            'status' => FeedbackItem::STATUS_OPEN,
        ]);

        $feedback->load(['user', 'category']);

        return response()->json([
            'message' => 'Feedback created successfully',
            'feedback' => $feedback,
        ], 201);
    }

    public function show(FeedbackItem $feedback): JsonResponse
    {
        $feedback->load(['user', 'category', 'comments.user', 'comments.replies.user']);

        return response()->json([
            'feedback' => $feedback,
        ]);
    }

    public function update(Request $request, FeedbackItem $feedback): JsonResponse
    {
        // Only allow users to update their own feedback or admins
        if ($feedback->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized to update this feedback',
            ], 403);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'category_id' => 'sometimes|required|exists:feedback_categories,id',
            'status' => 'sometimes|required|in:open,in_progress,resolved,closed',
        ]);

        $feedback->update($request->only(['title', 'description', 'category_id', 'status']));
        $feedback->load(['user', 'category']);

        return response()->json([
            'message' => 'Feedback updated successfully',
            'feedback' => $feedback,
        ]);
    }

    public function destroy(Request $request, FeedbackItem $feedback): JsonResponse
    {
        // Only allow users to delete their own feedback or admins
        if ($feedback->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized to delete this feedback',
            ], 403);
        }

        $feedback->delete();

        return response()->json([
            'message' => 'Feedback deleted successfully',
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = FeedbackCategory::all();

        return response()->json([
            'categories' => $categories,
        ]);
    }
}
