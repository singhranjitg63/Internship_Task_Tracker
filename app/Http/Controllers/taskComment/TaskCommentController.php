<?php

namespace App\Http\Controllers\TaskComment;

use App\Models\Task;
use App\Models\TaskComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class TaskCommentController extends Controller
{
    public function index(Task $task)
    {
        $comments = TaskComment::with(['user.role'])
            ->where('task_id', $task->id)
            ->latest()
            ->get();

        return view('comments.index', compact(
            'task',
            'comments'
        ));
    }

    public function store(Request $request, Task $task)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $task->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('comments.index', $task)
            ->with('success', 'Comment added successfully.');
    }
}
