<?php

namespace App\Repositories\Task;

use App\Models\Task;
use App\Models\User;
use App\Models\TaskReview;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskRepository
{
    //show listing of tasks index.
    public function getAllTask($request)
    {
        $query = Task::with(['intern.profile']);
        // Search Title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        // Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        // Priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        // Intern
        if ($request->filled('intern')) {
            $query->where('user_id', $request->intern);
        }
        // Deadline
        if ($request->filled('deadline')) {
            $query->whereDate('deadline', $request->deadline);
        }
        // Overdue
        if ($request->has('overdue')) {
            $query->whereDate('deadline', '<', now())->whereNotIn('status', ['approved']);
        }

        return $query->latest()->paginate(10)->withQueryString();
    }

    //store task in task database table 
    public function store($request)
    {
        try {
            DB::transaction(function () use ($request) {
                $fileName = null;
                if ($request->hasFile('attachment')) {
                    $fileName = time() . '.' . $request->attachment->extension();
                    $request->attachment->move(public_path('uploads/tasks'), $fileName);
                }

                Task::create([
                    'user_id' => $request->user_id,
                    'title' => $request->title,
                    'description' => $request->description,
                    'priority' => $request->priority,
                    'deadline' => $request->deadline,
                    'status' => 'pending',
                    'attachment' => $fileName,
                ]);
            });
            return true;
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    //edit task form
    public function editTask($id)
    {
        $task = Task::findOrFail($id);

        $interns = User::whereHas('role', function ($q) {
            $q->where('role_name', 'Intern');
        })->where('status', 'active')->get();

        return ['task' => $task, 'interns' => $interns,];
    }

    //update selected task
    public function updateTask($request, $id)
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $task = Task::findOrFail($id);

                if ($task->status === 'approved') {
                    return redirect()->back()->with('error', 'Approved task cannot be edited.');
                }

                $attachment = $task->attachment;

                if ($request->hasFile('attachment')) {

                    $attachment = time() . '.' . $request->attachment->extension();

                    $request->attachment->move(public_path('uploads/tasks'), $attachment);
                }

                $task->update([
                    'title'       => $request->title,
                    'description' => $request->description,
                    'user_id'     => $request->user_id,
                    'priority'    => $request->priority,
                    'deadline'    => $request->deadline,
                    'status'      => $request->status,
                    'attachment'  => $attachment,
                ]);
            });
            return true;
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    //delete task 
    public function deleteTask($id)
    {
        try {
            $task = Task::findOrFail($id);
            $task->delete();

            return true;
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    //task detail viewtask
    public function taskDetail($id)
    {
        return Task::with([
            'intern.profile',
            'latestSubmission',
            'latestReview'
        ])->findOrFail($id);
    }

    //task review
    public function taskReview($id)
    {
        return Task::with([
            'intern.profile',
            'latestSubmission',
            'latestReview'
        ])->findOrFail($id);
    }

    //submit task review 
    public function submitReview($request, $id)
    {
        try {
            return DB::transaction(function () use ($request, $id) {
                $task = Task::findOrFail($id);

                if ($task->status !== 'submitted') {
                    return back()->with('error', 'Task already reviewed.');
                }

                TaskReview::create([
                    'task_id' => $task->id,
                    'reviewer_id' => Auth::id(),
                    'status' => $request->status,
                    'review_comment' => $request->review_comment,
                    'rejection_reason' => $request->rejection_reason,
                    'reviewed_at' => now()
                ]);

                $task->update(['status' => $request->status]);

                return $task->fresh();
            });
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    //mytask listing for intern
    public function myTasks()
    {
        return Task::with('submissions')
            ->where('user_id', Auth::id())->latest()->paginate(10);
    }

    //detail of task for intern
    public function showMyTask($id)
    {
        return Task::with([
            'intern',
            'submissions',
            'comments.user',
            'latestReview'
        ])->findOrFail($id);
    }

    //download intern task 
    public function downloadTask(Task $task)
    {
        try{
        $filePath = public_path('uploads/tasks/' . $task->attachment);

        if (!file_exists($filePath)) {
            abort(404, 'File not found.');
        }

        return response()->download($filePath, $task->attachmente);
        }catch(\Exception $e){
            report($e);
            return false;
        }
    }
}
