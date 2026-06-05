<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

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

        $interns = User::where('status', 'active')->get();

        return view(
            'tasks.edit',
            compact('task', 'interns')
        );
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        if ($task->status == 'approved') {
            return back()
                ->with(
                    'error',
                    'Approved task cannot be edited.'
                );
        }

        $task->update([

            'title' => $request->title,

            'description' => $request->description,

            'user_id' => $request->user_id,

            'priority' => $request->priority,

            'deadline' => $request->deadline,

            'status' => $request->status,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with(
                'success',
                'Task Updated Successfully'
            );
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
}
