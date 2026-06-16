<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $request->validate([
            'comment' => 'required|max:1000'
        ]);

        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return redirect()
            ->route('comments.index', $task->id)
            ->with('success', 'Comment added successfully.');
    }
}