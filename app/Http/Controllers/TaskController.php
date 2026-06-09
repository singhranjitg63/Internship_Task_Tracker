<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('intern');

        if ($request->status) {

            $query->where('status', $request->status);
        }

        if ($request->priority) {

            $query->where('priority', $request->priority);
        }

        if ($request->intern) {

            $query->where('user_id', $request->intern);
        }

        $tasks = $query->latest()->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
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
        $task = Task::with(['intern.profile'])->findOrFail($id);
        return view('tasks.viewTask', compact('task'));
    }

    public function review($id)
    {
        $task = Task::with(['intern.profile'])
            ->findOrFail($id);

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

        $task->status = $request->status;
        $task->review_comment = $request->review_comment;
        $task->rejection_reason = $request->rejection_reason;
        $task->save();

        return redirect()
            ->route('tasks.view', $task->id)
            ->with('success', 'Task reviewed successfully.');
    }

    public function myTasks()
    {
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
            'comments.user'
        ])->findOrFail($id);

        return view(
            'myTask.show',
            compact('task')
        );
    }
}
