<?php

namespace App\Http\Controllers\TaskSubmission;

use App\Models\Task;
use App\Models\TaskSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTaskSubmissionRequest;
use Illuminate\Http\Request;
use App\Repositories\TaskSubmission\TaskSubmissionRepository;

class TaskSubmissionController extends Controller
{
    protected $taskSubmissionRepository;

    public function __construct(
        TaskSubmissionRepository $taskSubmissionRepository
    ) {
        $this->taskSubmissionRepository = $taskSubmissionRepository;
    }

    // Submission Listing
    public function index(Request $request)
    {
        $submissions = $this->taskSubmissionRepository->getAllSubmissions($request);

        return view('submissions.index', compact('submissions'));
    }

    // create submission 
    public function create(Task $task)
    {
        if ($task->user_id != Auth::id()) {
            abort(403);
        }

        $task = $this->taskSubmissionRepository->createSubmission($task);

        return view('submissions.create', $task);
    }

    // Store submission
    public function store(StoreTaskSubmissionRequest $request, Task $task)
    {
        $task = $this->taskSubmissionRepository->storeSubmission($request, $task);

        return redirect()->route('showMyTask', $task->id)->with('success', 'Task submitted successfully.');
    }

    // Show submission details
    public function show(TaskSubmission $submission)
    {
        $submission = $this->taskSubmissionRepository->showSubmission($submission);

        return view('submissions.show', compact('submission'));
    }

    //download submission task.
    public function download(TaskSubmission $submission)
    {
        return $this->taskSubmissionRepository
            ->downloadSubmission($submission);
    }
}
