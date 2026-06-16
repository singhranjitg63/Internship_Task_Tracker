<x-layout>

    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">Task Review</h2>
                <p class="text-secondary mb-0">
                    Review intern submission and take action
                </p>
            </div>

            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Task Detail
            </a>

        </div>

        <!-- Task Summary -->
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-light">
                <h4 class="mb-0">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>
                    Task Summary
                </h4>
            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>
                                <th width="180">Task Title</th>
                                <td>{{ $task->title }}</td>
                            </tr>

                            <tr>
                                <th>Assigned Intern</th>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($task->intern && $task->intern->profile && $task->intern->profile->image)
                                        <img src="{{ asset('uploads/interns/'.$task->intern->profile->image) }}"
                                            alt="{{ $task->intern->name }}" width="50" height="50" class="rounded-circle border object-fit-cover">
                                        @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($task->intern->name ?? 'Intern') }}&background=random"
                                            alt="{{ $task->intern->name }}" width="50" height="50" class="rounded-circle border">
                                        @endif
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $task->intern->name ?? 'N/A' }}
                                            </div>
                                            <small class="text-muted">
                                                Intern
                                            </small>
                                        </div>
                                    </div>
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

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>
                                <th width="180">Deadline</th>
                                <td>{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</td>
                            </tr>

                            <tr>
                                <th>Current Status</th>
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
                                <th>Created Date</th>
                                <td>{{ $task->created_at->format('d M Y, h:i A') }}</td>
                            </tr>

                        </table>

                    </div>

                    <div class="col-12">

                        <h6>Description</h6>

                        <p class="text-muted mb-0 fs-6">
                            {{ $task->description }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- Submission Details -->
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-success-subtle">

                <h4 class="mb-0">
                    <i class="bi bi-upload text-success me-2"></i>
                    Submission Details
                </h4>

            </div>

            <div class="card-body">

                @if($task->latestSubmission)

                <table class="table table-borderless align-middle">

                    <tr>

                        <th width="200">
                            Submission Note
                        </th>

                        <td>

                            {{ $task->latestSubmission->submission_note ?? 'No submission note available.' }}

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Submission File
                        </th>

                        <td>

                            @if($task->latestSubmission->submission_file)

                            <div class="border rounded p-3 d-flex justify-content-between align-items-center">

                                <div class="d-flex align-items-center gap-3">

                                    <i class="bi bi-file-earmark fs-2 text-primary"></i>

                                    <div>

                                        <div class="fw-semibold">

                                            {{ $task->latestSubmission->submission_file }}

                                        </div>

                                    </div>

                                </div>

                                <a href="{{ asset('uploads/submissions/'.$task->latestSubmission->submission_file) }}"
                                    target="_blank"
                                    class="btn btn-outline-primary">

                                    <i class="bi bi-download me-1"></i>

                                    View File

                                </a>

                            </div>

                            @else

                            <span class="text-muted">

                                No file uploaded.

                            </span>

                            @endif

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Submitted Date
                        </th>

                        <td>

                            {{ \Carbon\Carbon::parse($task->latestSubmission->submitted_at)->format('d M Y, h:i A') }}

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Submitted By
                        </th>

                        <td>

                            {{ $task->intern->name }}

                        </td>

                    </tr>

                </table>

                @else

                <div class="alert alert-warning mb-0">

                    No submission received yet.

                </div>

                @endif

            </div>

        </div>

        <!-- Review Form -->
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-light">
                <h4 class="mb-0">
                    <i class="bi bi-shield-check text-purple me-2"></i>
                    Review Form
                </h4>
            </div>

            <div class="card-body">

                <form action="{{ route('tasks.review.submit', $task->id) }}" method="POST">
                    @csrf

                    <!-- Decision -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Review Decision
                            <span class="text-danger">*</span>
                        </label>

                        <div class="d-flex gap-3">

                            <div class="form-check">

                                <input class="form-check-input"
                                    type="radio"
                                    name="status"
                                    value="approved"
                                    id="approve">

                                <label class="form-check-label"
                                    for="approve">

                                    Approve

                                </label>

                            </div>

                            <div class="form-check">

                                <input class="form-check-input"
                                    type="radio"
                                    name="status"
                                    value="rejected"
                                    id="reject">

                                <label class="form-check-label"
                                    for="reject">

                                    Reject

                                </label>

                            </div>

                        </div>

                    </div>

                    <!-- Comment -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Review Comment
                        </label>

                        <textarea class="form-control"
                            rows="4"
                            name="review_comment"
                            placeholder="Enter review comment..."></textarea>

                        <small class="text-muted">
                            This comment will be visible to the intern.
                        </small>

                    </div>

                    <!-- Rejection Reason -->
                    <div class="mb-4 d-none" id="rejectionBox">

                        <label class="form-label fw-semibold">
                            Rejection Reason
                            <span class="text-danger">*</span>
                        </label>

                        <textarea
                            class="form-control"
                            rows="4"
                            name="rejection_reason"></textarea>

                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-3">

                        <a href="{{ route('tasks.index') }}"
                            class="btn btn-outline-secondary">

                            Cancel

                        </a>

                        <button type="submit"
                            name="status"
                            value="rejected"
                            class="btn btn-danger">

                            <i class="bi bi-x-lg me-2"></i>
                            Reject Task

                        </button>

                        <button type="submit"
                            name="status"
                            value="approved"
                            class="btn btn-success">

                            <i class="bi bi-check-circle me-2"></i>
                            Approve Task

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <!-- Note -->
        <div class="alert alert-warning">

            <div class="d-flex align-items-start gap-2">

                <i class="bi bi-info-circle-fill"></i>

                <div>
                    <strong>Note</strong><br>

                    Once approved, the task will be marked as completed and the
                    intern will not be able to make new submissions.
                </div>

            </div>

        </div>

        <!-- Footer -->
        <div class="text-center text-muted small mt-4">
            © 2025 Internship Task Tracker. All rights reserved.
        </div>

    </div>

</x-layout>