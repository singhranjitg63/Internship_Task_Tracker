<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\ReviewTaskRequest;
use App\Repositories\Task\TaskRepository;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskRepository;

    public function __construct(
        TaskRepository $taskRepository
    ) {
        $this->taskRepository = $taskRepository;
    }

    // listing task index
    public function index(Request $request)
    {
        $this->authorize('viewAny', Task::class);
        $tasks = $this->taskRepository->getAllTask($request);

        $interns = User::whereHas('role', function ($q) {
            $q->where('role_name', 'Intern');
        })->get();

        return view('tasks.index', compact('tasks', 'interns'));
    }

    //show create task form
    public function create()
    {
        $this->authorize('create', Task::class);

        $interns = User::whereHas('role', function ($q) {
            $q->where('role_name', 'Intern');
        })->where('status', 'active')->get();

        return view('tasks.create', compact('interns'));
    }

    //store task 
    public function store(StoreTaskRequest $request)
    {
        $this->authorize('create', Task::class);

        $this->taskRepository->store($request);

        return redirect()->route('tasks.index')->with('success', 'Task Created Successfully');
    }

    //show edit task form
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('update', $task);

        $task = $this->taskRepository->editTask($id);

        return view('tasks.edit', $task);
    }

    //upate selected task
    public function update(UpdateTaskRequest $request, $id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('update', $task);

        $this->taskRepository->updateTask($request, $id);

        return redirect()->route('tasks.index')->with('success', 'Task Updated Successfully');
    }

    //delete task 
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $this->authorize('delete', $task);

        $this->taskRepository->deleteTask($id);

        return redirect()->route('tasks.index')->with('success', 'Intern deleted successfully.');
    }

    //show task detail
    public function viewTask($id)
    {
        $task = $this->taskRepository->taskDetail($id);

        return view('tasks.viewTask', compact('task'));
    }

    //show review form
    public function review($id)
    {
        $this->authorize('review', Task::class);
        $task = $this->taskRepository->taskReview($id);

        if ($task->status !== 'submitted') {
            return redirect()
                ->route('tasks.view', $task->id)
                ->with('error', 'Only submitted tasks can be reviewed.');
        }
        return view('tasks.review', compact('task'));
    }

    //store review of task
    public function submitReview(ReviewTaskRequest $request, $id)
    {
        $this->authorize('review', Task::class);
        $task = $this->taskRepository->submitReview($request, $id);

        return redirect()->route('tasks.view', $task->id)->with('success', 'Task reviewed successfully.');
    }

    // listing mytask for intern
    public function myTasks()
    {
        $this->authorize('myTasks', Task::class);
        $tasks = $this->taskRepository->myTasks();

        return view('myTask.index', compact('tasks'));
    }

    //detail of task for intern
    public function showMyTask($id)
    {
        $this->authorize('myTasks', Task::class);
        $task = $this->taskRepository->showMyTask($id);

        return view('myTask.show', compact('task'));
    }

    public function startTask(Task $task)
    {
        // Only change status if task is pending
        if ($task->status === 'pending') {
            $task->update(['status' => 'in_progress']);
        }

        return redirect()->route('tasks.myTasks', $task->id);
    }

    //download intern task.
    public function download(Task $task)
    {
        return $this->taskRepository
            ->downloadTask($task);
    }
}
