<x-layout>

    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">My Tasks</h2>
                <p class="text-muted mb-0">
                    View and manage your assigned tasks only
                </p>
            </div>

            <div class="alert alert-primary mb-0">
                <i class="bi bi-info-circle me-2"></i>
                You are viewing only the tasks assigned to you.
            </div>

        </div>

        <!-- Filters -->
        <div class="card shadow-sm mb-2">

            <div class="card-body">

                <form>

                    <div class="row g-3 align-items-end">

                        <div class="col-md-3">

                            <label class="form-label">
                                Search by title
                            </label>

                            <input type="text"
                                class="form-control"
                                placeholder="Enter task title...">

                        </div>

                        <div class="col-md-2">

                            <label class="form-label">
                                Status
                            </label>

                            <select class="form-select">
                                <option>All Statuses</option>
                                <option>Pending</option>
                                <option>In Progress</option>
                                <option>Submitted</option>
                                <option>Approved</option>
                                <option>Rejected</option>
                            </select>

                        </div>

                        <div class="col-md-2">

                            <label class="form-label">
                                Priority
                            </label>

                            <select class="form-select">
                                <option>All Priorities</option>
                                <option>High</option>
                                <option>Medium</option>
                                <option>Low</option>
                            </select>

                        </div>

                        <div class="col-md-2">

                            <label class="form-label">
                                Deadline
                            </label>

                            <input type="date" class="form-control">

                        </div>

                        <div class="col-md-3 d-flex gap-2">

                            <button type="reset"
                                class="btn btn-outline-secondary flex-fill">

                                <i class="bi bi-arrow-counterclockwise me-2"></i>
                                Reset

                            </button>

                            <button type="submit"
                                class="btn btn-primary flex-fill">

                                <i class="bi bi-funnel me-2"></i>
                                Apply

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <!-- Tasks Table -->
        <div class="card shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>Task Title</th>
                                <th>Priority</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Review Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($tasks as $task)

                            <tr>

                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <div>
                                            <i class="bi bi-file-earmark-text fs-3 text-primary"></i>
                                        </div>

                                        <div>

                                            <a href="{{ route('showMyTask', $task->id) }}"
                                                class="fw-semibold text-decoration-none">

                                                {{ $task->title }}

                                            </a>

                                            <small class="text-muted">
                                                {{ Str::limit($task->description, 50) }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>

                                    @if($task->priority == 'High')
                                    <span class="badge bg-danger">
                                        High
                                    </span>

                                    @elseif($task->priority == 'Medium')
                                    <span class="badge bg-warning text-dark">
                                        Medium
                                    </span>

                                    @else
                                    <span class="badge bg-success">
                                        Low
                                    </span>
                                    @endif

                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($task->deadline)->format('M d, Y') }}
                                </td>

                                <td>

                                    @if($task->status == 'pending')
                                    <span class="badge bg-secondary">
                                        Pending
                                    </span>

                                    @elseif($task->status == 'in_progress')
                                    <span class="badge bg-primary">
                                        In Progress
                                    </span>

                                    @elseif($task->status == 'submitted')
                                    <span class="badge bg-info text-dark">
                                        Submitted
                                    </span>

                                    @elseif($task->status == 'approved')
                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                    @elseif($task->status == 'rejected')
                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                    @endif

                                </td>

                                <td>

                                    @php
                                    $submission = $task->submissions->last();
                                    @endphp

                                    @if($submission && $submission->rejection_reason)

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                    @elseif($task->status == 'submitted')

                                    <span class="badge bg-warning text-dark">
                                        Under Review
                                    </span>

                                    @elseif($task->status == 'approved')

                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                    @else

                                    <span class="badge bg-secondary">
                                        Awaiting Review
                                    </span>

                                    @endif

                                </td>

                                <td>
                                    <a href="{{ route('showMyTask', $task->id) }}"
                                        class="btn btn-outline-info btn-sm">

                                        View Details

                                    </a>

                                    @if($task->status == 'pending')

                                    <a href="{{ route('tasks.start',$task->id) }}"
                                        class="btn btn-primary btn-sm">

                                        Start Task

                                    </a>

                                    @endif

                                    @if($task->status == 'in_progress')

                                    <a href="{{ route('submissions.create', $task->id) }}"
                                        class="btn btn-success btn-sm">

                                        Submit Task

                                    </a>

                                    @endif

                                    @if($task->status === 'submitted' && $submission)

                                    <a href="{{ route('submissions.show',$submission->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        View Submission
                                    </a>

                                    @endif

                                    @if($task->status == 'rejected')

                                    <a href="{{ route('submissions.create',$task->id) }}"
                                        class="btn btn-outline-danger btn-sm">

                                        Resubmit

                                    </a>
                                    @endif
                                    @if($task->status == 'approved')

                                    <a href="{{ route('submissions.show',$submission->id) }}"
                                        class="btn btn-outline-secondary btn-sm">

                                        View

                                    </a>

                                    @endif

                                </td>

                            </tr>

                            @empty

                            <tr>

                                <td colspan="6" class="text-center py-4">

                                    No tasks found.

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="card-footer bg-white">

                <div class="d-flex justify-content-between align-items-center">

                    <small class="text-muted">
                        Showing {{ $tasks->count() }} results
                    </small>

                    {{ $tasks->links() }}

                </div>

            </div>

        </div>

        <!-- Footer -->
        <div class="text-center mt-4 text-muted">

            © 2025 Internship Task Tracker. All rights reserved.

        </div>

    </div>

</x-layout>