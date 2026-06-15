<x-layout>

    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold">Reports / Activity Log</h2>
                <p class="text-muted mb-0">
                    View major system actions and track activity across tasks and reviews.
                </p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-2">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-journal-text fs-1 text-primary"></i>
                <h3 class="fw-bold mt-2">
                    {{ $stats['totalLogs'] }}
                </h3>
                <h6>Total Logs</h6>
                <small class="text-muted">
                    All recorded actions
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-plus-square fs-1 text-success"></i>
                <h3 class="fw-bold mt-2">
                    {{ $stats['tasksCreated'] }}
                </h3>
                <h6>Tasks Created</h6>
                <small class="text-muted">
                    Total tasks created
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-send fs-1 text-primary"></i>
                <h3 class="fw-bold mt-2">
                    {{ $stats['submissions'] }}
                </h3>
                <h6>Submissions</h6>
                <small class="text-muted">
                    Total submissions
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-check-circle fs-1 text-success"></i>
                <h3 class="fw-bold mt-2">
                    {{ $stats['approvals'] }}
                </h3>
                <h6>Approvals</h6>
                <small class="text-muted">
                    Approved tasks
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-x-circle fs-1 text-danger"></i>
                <h3 class="fw-bold mt-2">
                    {{ $stats['rejections'] }}
                </h3>
                <h6>Rejections</h6>
                <small class="text-muted">
                    Rejected tasks
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-chat-left-text fs-1 text-warning"></i>
                <h3 class="fw-bold mt-2">
                    {{ $stats['comments'] ?? 0 }}
                </h3>
                <h6>Comments</h6>
                <small class="text-muted">
                    Total comments
                </small>
            </div>
        </div>
    </div>

</div>
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">

                <form method="GET"
                    action="{{ route('reports.index') }}">

                    <div class="row g-3">

                        <div class="col-md-3">
                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Search user or task">
                        </div>

                        <div class="col-md-2">
                            <select name="action"
                                class="form-select">

                                <option value="">All Actions</option>

                                <option value="Created"
                                    {{ request('action')=='Created' ? 'selected' : '' }}>
                                    Created
                                </option>

                                <option value="Submitted"
                                    {{ request('action')=='Submitted' ? 'selected' : '' }}>
                                    Submitted
                                </option>

                                <option value="Approved"
                                    {{ request('action')=='Approved' ? 'selected' : '' }}>
                                    Approved
                                </option>

                                <option value="Rejected"
                                    {{ request('action')=='Rejected' ? 'selected' : '' }}>
                                    Rejected
                                </option>

                            </select>
                        </div>

                        <div class="col-md-2">

                            <select name="role"
                                class="form-select">

                                <option value="">All Roles</option>

                                <option value="Intern"
                                    {{ request('role')=='Intern' ? 'selected' : '' }}>
                                    Intern
                                </option>

                                <option value="Team Lead"
                                    {{ request('role')=='Team Lead' ? 'selected' : '' }}>
                                    Team Lead
                                </option>

                            </select>

                        </div>

                        <div class="col-md-2">
                            <input type="date"
                                name="from_date"
                                value="{{ request('from_date') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-2">
                            <input type="date"
                                name="to_date"
                                value="{{ request('to_date') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-1">
                            <button class="btn btn-primary w-100">
                                Filter
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

        <!-- Activity Table -->
        <div class="card">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>Date & Time</th>
                                <th>User</th>
                                <th>Role</th>
                                <th>Action</th>
                                <th>Task</th>
                                <th>Description</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($logs as $log)

                            <tr>

                                <td>
                                    <span class="text-muted">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($log['date'])->format('d M Y h:i A') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-circle fs-5 text-secondary"></i>
                                        <span class="fw-semibold">
                                            {{ $log['user'] }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    @if($log['role'] == 'Team Lead')
                                    <span class="badge bg-primary-subtle text-primary border">
                                        {{ $log['role'] }}
                                    </span>
                                    @else
                                    <span class="badge bg-success-subtle text-success border">
                                        {{ $log['role'] }}
                                    </span>
                                    @endif
                                </td>

                                <td>

                                    @switch($log['action'])

                                    @case('Created')
                                    <span class="badge bg-primary-subtle text-primary border">
                                        <i class="bi bi-file-earmark-plus me-1"></i>
                                        Created
                                    </span>
                                    @break

                                    @case('Assigned')
                                    <span class="badge bg-success-subtle text-success border">
                                        <i class="bi bi-person-check me-1"></i>
                                        Assigned
                                    </span>
                                    @break

                                    @case('Submitted')
                                    <span class="badge bg-info-subtle text-info border">
                                        <i class="bi bi-send me-1"></i>
                                        Submitted
                                    </span>
                                    @break

                                    @case('Approved')
                                    <span class="badge bg-success-subtle text-success border">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Approved
                                    </span>
                                    @break

                                    @case('Rejected')
                                    <span class="badge bg-danger-subtle text-danger border">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Rejected
                                    </span>
                                    @break

                                    @case('Commented')
                                    <span class="badge bg-warning-subtle text-warning border">
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        Commented
                                    </span>
                                    @break

                                    @default
                                    <span class="badge bg-secondary">
                                        {{ $log['action'] }}
                                    </span>

                                    @endswitch

                                </td>

                                <td>
                                    <span class="fw-semibold text-primary">
                                        {{ $log['task'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $log['description'] }}
                                    </span>
                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                                    <h6 class="text-muted">
                                        No Records Found
                                    </h6>

                                </td>
                            </tr>



                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="card-footer">

                <div class="d-flex justify-content-between align-items-center">

                    <small class="text-muted">
                        Showing {{ $logs->count() }} results
                    </small>


                </div>

            </div>

        </div>

    </div>

</x-layout>