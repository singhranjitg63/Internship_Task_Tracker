<?php

namespace App\Repositories\TaskSubmission;

use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskSubmissionRepository
{
    // Submission Listing
    public function getAllSubmissions($request)
    {
        $user = Auth::user();

        $query = TaskSubmission::with(['task.latestReview', 'user']);

        if ($user->role->role_name === 'Intern') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('task')) {
            $query->whereHas('task', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->task . '%');
            });
        }

        if ($request->filled('status')) {
            $query->whereHas('task', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        return $query->latest()->paginate(10)->withQueryString();
    }

    // Create Submission Form
    public function createSubmission(Task $task)
    {
        return [
            'task' => $task,
            'lastSubmission' => $task->submissions()
                ->latest()
                ->first()
        ];
    }

    // Store Submission
    public function storeSubmission($request, Task $task)
    {
        try {

            DB::transaction(function () use ($request, $task) {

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
            });

            return true;
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    // Show Submission
    public function showSubmission(TaskSubmission $submission)
    {
        return $submission->load(['task.latestReview', 'user']);
    }

    //download submission task 
    public function downloadSubmission(TaskSubmission $submission)
    {
        try {
            $filePath = public_path('uploads/submissions/' . $submission->submission_file);

            if (!file_exists($filePath)) {
                abort(404, 'File not found.');
            }

            return response()->download($filePath, $submission->submission_file);
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }
}
