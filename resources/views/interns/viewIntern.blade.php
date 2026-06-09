<x-layout>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Intern Profile</h2>
            <p class="text-secondary mb-0">
                View intern information and assigned tasks
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('internsListing') }}"
                class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-2"></i>
                Back to Interns

            </a>

            <a href="{{ route('interns.edit',$intern->id) }}"
                class="btn btn-outline-primary">

                <i class="bi bi-pencil-square me-2"></i>
                Edit Intern

            </a>

            <a href="{{ route('tasks.create')}}"
                class="btn btn-success">

                <i class="bi bi-person-plus me-2"></i>
                Assign Task

            </a>

        </div>

    </div>

    <div class="row g-4">

        <!-- Intern Info -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-person-fill text-primary me-2"></i>

                        Intern Information

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4 text-center">

                            @if($intern->profile && $intern->profile->image)

                            <img src="{{ asset('uploads/interns/'.$intern->profile->image) }}"
                                class="rounded-circle img-fluid"
                                width="150">

                            @else

                            <img src="https://ui-avatars.com/api/?name={{ urlencode($intern->name) }}&size=150"
                                class="rounded-circle img-fluid">

                            @endif
                        </div>

                        <div class="col-md-8">

                            <table class="table table-borderless">

                                <tr>
                                    <th>Name</th>
                                    <td>{{ $intern->name }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $intern->email }}</td>
                                </tr>

                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $intern->profile->phone ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Joining Date</th>
                                    <td>
                                        {{ $intern->profile && $intern->profile->joining_date
        ? \Carbon\Carbon::parse($intern->profile->joining_date)->format('d M Y')
        : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($intern->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                        @else
                                        <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Created Date</th>
                                    <td>
                                        {{ $intern->created_at->format('d M Y, h:i A') }}
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Summary -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-bar-chart-fill text-primary me-2"></i>

                        Assigned Task Summary

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-2">

                            <div class="card bg-light border-0 text-center">

                                <div class="card-body">

                                    <i class="bi bi-clipboard-check fs-2 text-primary"></i>

                                    <h2 class="fw-bold mt-2">{{ $totalTasks }}</h2>

                                    <small>Total Tasks</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="card bg-warning-subtle border-0 text-center">

                                <div class="card-body">

                                    <i class="bi bi-clock fs-2 text-warning"></i>

                                    <h2 class="fw-bold mt-2">{{ $pendingTasks }}</h2>

                                    <small>Pending</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="card bg-primary-subtle border-0 text-center">

                                <div class="card-body">

                                    <i class="bi bi-hourglass-split fs-2 text-primary"></i>

                                    <h2 class="fw-bold mt-2">{{ $inProgressTasks }}</h2>

                                    <small>In Progress</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="card bg-info-subtle border-0 text-center">

                                <div class="card-body">

                                    <i class="bi bi-upload fs-2 text-info"></i>

                                    <h2 class="fw-bold mt-2">{{ $submittedTasks }}</h2>

                                    <small>Submitted</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="card bg-success-subtle border-0 text-center">

                                <div class="card-body">

                                    <i class="bi bi-check-circle fs-2 text-success"></i>

                                    <h2 class="fw-bold mt-2">{{ $approvedTasks }}</h2>

                                    <small>Approved</small>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-2">

                            <div class="card bg-danger-subtle border-0 text-center">

                                <div class="card-body">

                                    <i class="bi bi-x-circle fs-2 text-danger"></i>

                                    <h2 class="fw-bold mt-2">{{ $rejectedTasks }}</h2>

                                    <small>Rejected</small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Assigned Tasks -->
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white">

            <h5 class="fw-bold mb-0">

                <i class="bi bi-clipboard2-check text-primary me-2"></i>

                Assigned Tasks

            </h5>

        </div>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>#</th>
                        <th>Task Title</th>
                        <th>Priority</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($intern->tasks as $task)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $task->title }}</td>
                        <td>
                            @if($task->priority == 'high')
                            <span class="badge bg-danger">High</span>
                            @elseif($task->priority == 'medium')
                            <span class="badge bg-warning text-dark">Medium</span>
                            @else
                            <span class="badge bg-success">Low</span>
                            @endif
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                        </td>
                        <td>
                            @if($task->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($task->status == 'in_progress')
                            <span class="badge bg-primary">In Progress</span>
                            @elseif($task->status == 'submitted')
                            <span class="badge bg-info">Submitted</span>
                            @elseif($task->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                            @elseif($task->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            {{ $task->updated_at->format('d M Y, h:i A') }}
                        </td>
                        <td>
                            <a href="{{ route('tasks.view', $task->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No tasks assigned yet.
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer bg-white d-flex justify-content-between align-items-center">

            <span class="text-secondary">
                Showing 1 to 5 of 12 tasks
            </span>



        </div>

    </div>

</x-layout>