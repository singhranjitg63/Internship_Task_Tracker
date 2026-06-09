<x-layout>

    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>
                <h2 class="fw-bold mb-1">Task Detail</h2>
                <p class="text-secondary mb-0">
                    View task information, submission, review status, and discussion
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                <a href="{{ route('tasks.index') }}"
                    class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Back to Tasks
                </a>

                <a href="{{ route('tasks.edit',$task->id) }}"
                    class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Task
                </a>

                <a href="{{ route('tasks.review', $task->id) }}"
                    class="btn btn-primary">
                    <i class="bi bi-file-earmark-check me-2"></i>
                    Review Submission
                </a>

            </div>

        </div>

        <!-- Task Information -->
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white">
                <h5 class="mb-0 text-primary">
                    <i class="bi bi-info-circle me-2"></i>
                    Task Information
                </h5>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-lg-7">

                        <table class="table table-borderless">

                            <tr>
                                <th width="180">Task Title</th>
                                <td>{{ $task->title }}</td>
                            </tr>

                            <tr>
                                <th>Description</th>
                                <td>{{ $task->description }}</td>
                            </tr>

                            <tr>
                                <th>Assigned Intern</th>
                                <td>
                                    <i class="bi bi-person me-1"></i>
                                    {{ $task->intern->name ?? 'N/A' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Priority</th>
                                <td>
                                    @if($task->priority == 'high')
                                    <span class="badge bg-danger">High</span>
                                    @elseif($task->priority == 'medium')
                                    <span class="badge bg-warning text-dark">Medium</span>
                                    @else
                                    <span class="badge bg-success">Low</span>
                                    @endif
                                </td>
                            </tr>

                        </table>

                    </div>

                    <div class="col-lg-5">

                        <table class="table table-borderless">

                            <tr>
                                <th width="150">Deadline</th>
                                <td>
                                    {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                </td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge
@if($task->status == 'pending') bg-warning text-dark
@elseif($task->status == 'in_progress') bg-primary
@elseif($task->status == 'submitted') bg-info
@elseif($task->status == 'approved') bg-success
@elseif($task->status == 'rejected') bg-danger
@endif">
                                        {{ ucfirst(str_replace('_',' ',$task->status)) }}
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <th>Attachment</th>
                                <td>
                                    @if($task->attachment)

                                    <a href="{{ asset('uploads/tasks/' . $task->attachment) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-secondary">

                                        <i class="bi bi-paperclip"></i>

                                        {{ $task->attachment }}

                                    </a>

                                    @else

                                    <span class="text-muted">
                                        No Attachment
                                    </span>

                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Created Date</th>
                                <td>
                                    {{ $task->created_at->format('d M Y, h:i A') }}
                                </td>
                            </tr>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        <!-- Submission + Review -->
        <div class="row g-4">

            <!-- Submission -->
            <div class="col-lg-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-header bg-white d-flex justify-content-between">

                        <h5 class="mb-0 text-primary">
                            <i class="bi bi-upload me-2"></i>
                            Submission
                        </h5>

                        <span class="badge bg-success">
                            Submission Received
                        </span>

                    </div>

                    <div class="card-body">

                        <div class="mb-4">

                            <label class="fw-semibold">
                                Submission Note
                            </label>

                            <p class="mt-2 mb-0">
                                I have integrated the Task Module with backend APIs.
                                CRUD operations are working properly with validation
                                and authentication handling.
                            </p>

                        </div>

                        <hr>

                        <div class="mb-3">

                            <strong>Submission File</strong>

                            <div class="mt-2">
                                <a href="#"
                                    class="btn btn-outline-secondary btn-sm">

                                    <i class="bi bi-file-earmark-zip me-2"></i>

                                    api-integration-submission.zip

                                </a>
                            </div>

                        </div>

                        <div class="mb-3">
                            <strong>Submitted Date:</strong>
                            May 26, 2025, 04:15 PM
                        </div>

                        <div>
                            <strong>Intern Name:</strong>
                            Rahul Sharma
                        </div>

                    </div>

                </div>

            </div>

            <!-- Review -->
            <div class="col-lg-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-header bg-white d-flex justify-content-between align-items-center">

                        <h5 class="mb-0 text-primary">
                            <i class="bi bi-star me-2"></i>
                            Review Submission
                        </h5>

                        <div class="d-flex gap-2">

                            <button class="btn btn-success btn-sm">
                                <i class="bi bi-hand-thumbs-up me-1"></i>
                                Approve
                            </button>

                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-hand-thumbs-down me-1"></i>
                                Reject
                            </button>

                        </div>

                    </div>

                    <div class="card-body">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Review Comment
                            </label>

                            <textarea
                                rows="3"
                                class="form-control"
                                placeholder="Enter review comment"></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Rejection Reason
                            </label>

                            <textarea
                                rows="3"
                                class="form-control"
                                placeholder="Required only if rejecting"></textarea>

                        </div>

                        <div class="alert alert-info mb-0">

                            <i class="bi bi-info-circle me-2"></i>

                            Approval is available because the task is submitted.
                            Rejection requires a reason.

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Comments -->
        <div class="card shadow-sm border-0 mt-4">

            <div class="card-header bg-white">

                <h5 class="mb-0 text-primary">
                    <i class="bi bi-chat-left-text me-2"></i>
                    Comments
                </h5>

            </div>

            <div class="card-body">

                <!-- Comment -->
                <div class="d-flex gap-3 mb-4">

                    <img src="https://i.pravatar.cc/50?img=12"
                        class="rounded-circle"
                        width="45">

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between">

                            <div>

                                <strong>Amit Verma</strong>

                                <span class="badge bg-primary ms-2">
                                    Team Lead
                                </span>

                            </div>

                            <small class="text-muted">
                                May 22, 2025
                            </small>

                        </div>

                        <p class="mb-0 mt-2">
                            Please make sure to handle edge cases for update
                            and delete operations.
                        </p>

                    </div>

                </div>

                <!-- Comment -->
                <div class="d-flex gap-3 mb-4">

                    <img src="https://i.pravatar.cc/50?img=15"
                        class="rounded-circle"
                        width="45">

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between">

                            <div>

                                <strong>Rahul Sharma</strong>

                                <span class="badge bg-success ms-2">
                                    Intern
                                </span>

                            </div>

                            <small class="text-muted">
                                May 24, 2025
                            </small>

                        </div>

                        <p class="mb-0 mt-2">
                            Changes completed. Please review the latest submission.
                        </p>

                    </div>

                </div>

                <hr>

                <!-- Add Comment -->
                <form>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Add Comment
                        </label>

                        <textarea
                            rows="3"
                            class="form-control"
                            placeholder="Type your comment here..."></textarea>

                    </div>

                    <div class="text-end">

                        <button class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>
                            Submit Comment
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layout>