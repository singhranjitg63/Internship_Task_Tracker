<?php

namespace App\Http\Controllers\TaskSubmission;

use App\Models\Task;
use App\Models\TaskSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTaskSubmissionRequest;
use Illuminate\Http\Request;

class TaskSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = TaskSubmission::with(['task.latestReview','user']);

        // Intern sees only own submissions
        if ($user->role->role_name === 'Intern') {

            $query->where('user_id', $user->id);
        }

        // Filter by Task Title
        if ($request->filled('task')) {
            $query->whereHas('task', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->task . '%');
            });
        }

        // Filter by Task Status
        if ($request->filled('status')) {
            $query->whereHas('task', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $submissions = $query->latest()->paginate(10)->withQueryString();

        return view('submissions.index',compact('submissions'));
    }

    // create submission 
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

        $task->update(['status' => 'submitted']);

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
