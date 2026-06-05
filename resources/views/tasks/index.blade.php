<x-layout>

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Tasks</h1>
            <p class="text-muted mb-0">
                View, search and manage all tasks assigned to interns.
            </p>
        </div>

        <a href="{{ route('tasks.create')}}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Create Task
        </a>
    </div>

    <!-- Filters -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <div class="row g-3">

                <div class="col-lg-3">
                    <label class="form-label fw-semibold">
                        Search by title
                    </label>
                    <input type="text"
                        class="form-control"
                        placeholder="Search task title...">
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-semibold">
                        Status
                    </label>
                    <select class="form-select">
                        <option>All Statuses</option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-semibold">
                        Priority
                    </label>
                    <select class="form-select">
                        <option>All Priorities</option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-semibold">
                        Assigned Intern
                    </label>
                    <select class="form-select">
                        <option>All Interns</option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-semibold">
                        Deadline
                    </label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-lg-6 d-flex align-items-center">
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox">
                        <label class="form-check-label">
                            Show overdue only
                        </label>
                    </div>
                </div>

                <div class="col-lg-6 text-lg-end">
                    <button class="btn btn-outline-secondary mt-3 me-2">
                        <i class="bi bi-arrow-repeat"></i>
                        Reset Filters
                    </button>

                    <button class="btn btn-primary mt-3">
                        <i class="bi bi-funnel"></i>
                        Apply Filters
                    </button>
                </div>

            </div>

        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Task Title</th>
                            <th>Assigned Intern</th>
                            <th>Priority</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Attachment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>


                        @foreach($tasks as $task)

                        <tr>
                            <td>{{ $loop->iteration  }}</td>
                            <td>{{ $task->title }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($task->intern->profile && $task->intern->profile->image)
                                    <img src="{{ asset('uploads/interns/' . $task->intern->profile->image) }}"
                                        class="rounded-circle"
                                        width="45"
                                        height="45"
                                        alt="{{ $task->intern->name }}">
                                    @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($task->intern->name) }}"
                                        class="rounded-circle"
                                        width="45"
                                        height="45"
                                        alt="{{ $task->intern->name }}">
                                    @endif
                                    <span class="fw-semibold">
                                        {{ $task->intern->name }}
                                    </span>
                                </div>
                            </td>
                            <td>{{ ucfirst($task->priority) }}</td>
                            <td>{{ $task->deadline }}</td>
                            <td>{{ ucfirst($task->status) }}</td>
                            <td>0</td>
                            <td class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('tasks.view', $task->id) }}"
                                    class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('tasks.edit', $task->id)}}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('tasks.delete', $task->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this task?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                            </td>
                        </tr>
                        @endforeach



                    </tbody>

                </table>

            </div>

        </div>

        <!-- Pagination -->
        <div class="card-footer bg-white">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                <div class="text-muted">
                    Showing 1 to 8 of 24 tasks
                </div>

                <div class="d-flex align-items-center gap-3">

                    <select class="form-select" style="width: 140px;">
                        <option>10 per page</option>
                    </select>

                    <ul class="pagination mb-0">

                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>

                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="text-center text-muted small mt-4">
        © 2025 Internship Task Tracker. All rights reserved.
    </div>

</x-layout>