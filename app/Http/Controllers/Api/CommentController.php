<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeedbackComment;
use App\Models\FeedbackItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function store(Request $request, FeedbackItem $feedback): JsonResponse
    {
        try {
            $request->validate([
                'content' => 'required|string',
                'parent_id' => 'nullable|exists:feedback_comments,id',
            ]);

            // Extract mentions from content
            $mentions = $this->extractMentions($request->content);

            $comment = FeedbackComment::create([
                'content' => $request->content,
                'user_id' => $request->user()->id,
                'feedback_item_id' => $feedback->id,
                'parent_id' => $request->parent_id,
                'mentions' => $mentions,
            ]);

            $comment->load(['user']);

            return response()->json([
                'message' => 'Comment created successfully',
                'comment' => $comment,
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Comment creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to create comment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, FeedbackComment $comment): JsonResponse
    {
        // Only allow users to update their own comments
        if ($comment->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized to update this comment',
            ], 403);
        }

        $request->validate([
            'content' => 'required|string',
        ]);

        // Extract mentions from content
        $mentions = $this->extractMentions($request->content);

        $comment->update([
            'content' => $request->content,
            'mentions' => $mentions,
        ]);

        $comment->load(['user']);

        return response()->json([
            'message' => 'Comment updated successfully',
            'comment' => $comment,
        ]);
    }

    public function destroy(Request $request, FeedbackComment $comment): JsonResponse
    {
        // Only allow users to delete their own comments
        if ($comment->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized to delete this comment',
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully',
        ]);
    }

    public function searchUsers(Request $request): JsonResponse
    {
        try {
            // Validate the request
            $request->validate([
                'query' => 'required|string|min:1|max:255',
            ]);

            $query = trim($request->input('query'));
            
            // Ensure query is not empty after trimming
            if (empty($query)) {
                return response()->json([
                    'users' => [],
                ]);
            }

            // Search for users
            $users = User::where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->select(['id', 'name', 'email'])
            ->limit(10)
            ->get();

            return response()->json([
                'users' => $users,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Invalid search query',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('User search error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'message' => 'Failed to search users',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function extractMentions(string $content): array
    {
        preg_match_all('/@(\w+)/', $content, $matches);
        
        if (empty($matches[1])) {
            return [];
        }

        $usernames = $matches[1];
        $users = User::whereIn('name', $usernames)->pluck('id')->toArray();

        return $users;
    }
}
