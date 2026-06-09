<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskSubmissionController extends Controller
{
    public function index()
{
    $submissions = TaskSubmission::with(['task', 'user'])
        ->latest()
        ->paginate(10);

    return view('submissions.index', compact('submissions'));
}
    /**
     * Show submission form
     */
public function create(Task $task)
{
    $task->load('submissions');

    $lastSubmission = $task->submissions()
        ->latest()
        ->first();

    return view('submissions.index', compact(
        'task',
        'lastSubmission'
    ));
}

    /**
     * Store submission
     */
    public function store(Request $request, Task $task)
    {
        $request->validate([
            'submission_note' => 'required|string',
            'submission_file' => 'required|file|mimes:zip,pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $fileName = null;

        if ($request->hasFile('submission_file')) {

            $file = $request->file('submission_file');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('uploads/submissions'),
                $fileName
            );
        }

        TaskSubmission::create([
            'task_id'         => $task->id,
            'user_id'         => Auth::id(),
            'submission_note' => $request->submission_note,
            'submission_file' => $fileName,
            'submitted_at'    => now(),
        ]);

        $task->update([
            'status' => 'submitted'
        ]);

        return redirect()
            ->route('submissions.create', $task->id)
            ->with('success', 'Task submitted successfully.');
    }

    /**
     * Show submission details
     */
    public function show(TaskSubmission $submission)
    {
        return view(
            'submissions.show',
            compact('submission')
        );
    }
}