<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTaskSubmissionRequest;

class TaskSubmissionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = TaskSubmission::with([
            'task.latestReview',
            'user'
        ]);

        // Intern sees only own submissions
        if ($user->role->role_name === 'Intern') {

            $query->where('user_id', $user->id);
        }

        // Team Lead sees all submissions
        $submissions = $query->latest()->paginate(10);

        return view('submissions.index', compact('submissions'));
    }
    // Show submission form

    public function create(Task $task)
    {
        if ($task->user_id != Auth::id()) {
            abort(403);
        }

        $lastSubmission = $task->submissions()->latest()->first();

        return view('submissions.create', compact('task', 'lastSubmission'));
    }

    // Store submission

    public function store(StoreTaskSubmissionRequest $request, Task $task)
    {
        $fileName = null;

        if ($request->hasFile('submission_file')) {

            $file = $request->file('submission_file');

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(
                public_path('uploads/submissions'),
                $fileName
            );
        }

        TaskSubmission::create([

            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'submission_note' => $request->submission_note,
            'submission_file' => $fileName,
            'submitted_at' => now(),
        ]);

        $task->update([
            'status' => 'submitted'
        ]);

        return redirect()
            ->route('showMyTask', $task->id)
            ->with('success', 'Task submitted successfully.');
    }

    // Show submission details

    public function show(TaskSubmission $submission)
    {
        return view('submissions.show', compact('submission'));
    }
}
