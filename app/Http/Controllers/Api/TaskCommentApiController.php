<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskComment;
use Illuminate\Http\Request;

class TaskCommentApiController extends Controller
{
    // POST /api/tasks/{task}/comments
    public function store(Request $request, Task $task)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $comment = TaskComment::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return response()->json($comment, 201);
    }

    // DELETE /api/comments/{comment}
    public function destroy(Request $request, TaskComment $comment)
    {
        // Gali trinti: komentaro autorius ARBA užduoties kūrėjas
        $isAuthor = $comment->user_id === $request->user()->id;
        $isTaskOwner = $comment->task && $comment->task->creator_id === $request->user()->id;

        if (!$isAuthor && !$isTaskOwner) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $comment->delete();

        return response()->json(null, 204);
    }
}
