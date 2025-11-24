<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Events\CommentCreated;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Task $task)
    {
        $user = request()->user();

        if (!$user->isProjectMember($task->project_id) && !$user->isProjectOwner($task->project_id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $comments = $task->comments()->with('author')->get();

        return response()->json($comments);
    }

          public function store(StoreCommentRequest $request, Task $task)
    {
        $user = $request->user();

        if (!$user->isProjectMember($task->project_id) && !$user->isProjectOwner($task->project_id)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $comment = Comment::create([
            'task_id' => $task->id,
            'author_id' => $user->id,
            'body' => $request->body,
        ]);

        $comment->load(['author', 'task.project']);

        CommentCreated::dispatch($comment);

        return response()->json($comment, 201);
    }
    public function destroy(Request $request, Comment $comment)
    {
        $user = $request->user();

        // Тільки автор коментаря може його видалити
        if ($comment->author_id !== $user->id) {
            return response()->json(['error' => 'Access denied. Only comment author can delete comment.'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully']);
    }
}
