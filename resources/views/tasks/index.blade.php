<x-layout>

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Tasks</h2>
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
    <form method="GET" action="{{ route('tasks.index') }}">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                <div class="row g-3">

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">
                            Search by title
                        </label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search task title...">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ request('status')=='in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="submitted" {{ request('status')=='submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="approved" {{ request('status')=='approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">
                            Priority
                        </label>
                        <select name="priority" class="form-select">
                            <option value=""> All Priorities</option>
                            <option value="low" {{ request('priority')=='low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ request('priority')=='medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ request('priority')=='high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">
                            Assigned Intern
                        </label>
                        <select name="intern" class="form-select">
                            <option value="">All Interns</option>
                            @foreach($interns as $intern)
                            <option value="{{ $intern->id }}"
                                {{ request('intern') == $intern->id ? 'selected' : '' }}>
                                {{ $intern->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">
                            Deadline
                        </label>
                        <input type="date" name="deadline" value="{{ request('deadline') }}" class="form-control">
                    </div>

                    <div class="col-lg-6 d-flex align-items-center">
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="overdue" value="1" {{ request()->has('overdue') ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Show overdue only
                            </label>
                        </div>
                    </div>

                    <div class="col-lg-6 text-lg-end">
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat"></i>
                            Reset Filters
                        </a>

                        <a type="submit" class="btn btn-primary mt-3">
                            <i class="bi bi-funnel"></i>
                            Apply Filters
                        </a>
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
                                <td><i class="bi bi-paperclip text-primary "></i></td>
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

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <div class="text-muted">
                        Showing {{ $tasks->firstItem() ?? 0 }}
                        to {{ $tasks->lastItem() ?? 0 }}
                        of {{ $tasks->total() }} tasks
                    </div>

                    {{ $tasks->links() }}

                </div>

            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-muted small mt-4">
            © 2025 Internship Task Tracker. All rights reserved.
        </div>

</x-layout>