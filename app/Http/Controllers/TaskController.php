<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TaskReview;

class TaskController extends Controller
{
   public function index(Request $request)
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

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
        $query->whereDate('deadline', '<', now())
              ->whereNotIn('status', ['approved']);
    }

    $tasks = $query->latest()->paginate(10)
                    ->withQueryString();

    $interns = User::whereHas('role', function ($q) {
        $q->where('role_name', 'Intern');
    })->get();

    return view('tasks.index', compact(
        'tasks',
        'interns'
    ));
}

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $interns = User::whereHas('role', function ($q) {

            $q->where('role_name', 'Intern');
        })
            ->where('status', 'active')
            ->get();

        return view('tasks.create', compact('interns'));
    }

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required',

            'description' => 'required',

            'user_id' => 'required|exists:users,id',

            'priority' => 'required',

            'deadline' => 'required|date|after_or_equal:today',

            'attachment' => 'nullable|mimes:pdf,doc,docx,png,jpg,jpeg',
        ]);

        $fileName = null;

        if ($request->hasFile('attachment')) {

            $fileName = time() . '.' . $request->attachment->extension();

            $request->attachment->move(
                public_path('uploads/tasks'),
                $fileName
            );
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

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task Created Successfully');
    }

    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $task = Task::findOrFail($id);

        $interns = User::whereHas('role', function ($q) {
            $q->where('role_name', 'Intern');
        })
            ->where('status', 'active')
            ->get();

        return view('tasks.edit', compact('task', 'interns'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        if ($task->status === 'approved') {
            return redirect()
                ->back()
                ->with('error', 'Approved task cannot be edited.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'user_id'     => 'required|exists:users,id',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'required|date|after_or_equal:today',
            'status'      => 'required|in:pending,in_progress,submitted,approved,rejected',
            'attachment'  => 'nullable|mimes:pdf,doc,docx,png,jpg,jpeg|max:2048',
        ]);

        $attachment = $task->attachment;

        if ($request->hasFile('attachment')) {

            $attachment = time() . '.' .
                $request->attachment->extension();

            $request->attachment->move(
                public_path('uploads/tasks'),
                $attachment
            );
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

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task Updated Successfully');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Intern deleted successfully.');
    }

   public function viewTask($id)
{
    $task = Task::with([
        'intern.profile',
        'latestSubmission',
        'latestReview'
    ])->findOrFail($id);

    return view('tasks.viewTask', compact('task'));
}

    public function review($id)
    {
        $task = Task::with([
            'intern.profile',
            'latestSubmission',
            'latestReview'
        ])->findOrFail($id);

        if ($task->status !== 'submitted') {
            return redirect()
                ->back()
                ->with('error', 'Only submitted tasks can be reviewed.');
        }

        return view('tasks.review', compact('task'));
    }

    public function submitReview(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'review_comment' => 'nullable|string',
            'rejection_reason' => 'required_if:status,rejected'
        ]);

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

        $task->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('tasks.view', $task->id)
            ->with('success', 'Task reviewed successfully.');
    }

    public function myTasks()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $tasks = Task::with('submissions')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('myTask.index', compact('tasks'));
    }

    public function showMyTask($id)
    {
        $task = Task::with([
            'intern',
            'submissions',
            'comments.user',
            'latestReview'
        ])->findOrFail($id);

        return view('myTask.show', compact('task'));
    }

    public function startTask(Task $task)
    {
        // Only change status if task is pending
        if ($task->status === 'pending') {

            $task->update([
                'status' => 'in_progress'
            ]);
        }

        return redirect()
            ->route('tasks.myTasks', $task->id);
    }
}
