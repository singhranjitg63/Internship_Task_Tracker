<x-layout>
    <div class="dashboard-title mb-2">
        <h2>Intern Dashboard</h2>
        <p>Overview of your assigned tasks, progress, and upcoming deadlines</p>
    </div>

    <!-- Cards -->
    <div class="row g-4">
        <div class="col-lg-2 col-md-4">
            <div class="stat-card">
                <div class="icon-box blue">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <h6>My Total Tasks</h6>
                <h2 class="text-primary">{{ $totalTasks }}</h2>
            </div>
        </div>

        <div class="col-lg-2 col-md-4">
            <div class="stat-card">
                <div class="icon-box orange">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h6>Pending Tasks</h6>
                <h2 class="text-warning">{{ $pendingTasks }}</h2>
            </div>
        </div>

        <div class="col-lg-2 col-md-4">
            <div class="stat-card">
                <div class="icon-box purple">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <h6>In Progress</h6>
                <h2 class="text-info">{{ $inProgressTasks }}</h2>
            </div>
        </div>

        <div class="col-lg-2 col-md-4">
            <div class="stat-card">
                <div class="icon-box cyan">
                    <i class="bi bi-send"></i>
                </div>
                <h6>Submitted</h6>
                <h2 class="text-info">{{ $submittedTasks }}</h2>
            </div>
        </div>

        <div class="col-lg-2 col-md-4">
            <div class="stat-card">
                <div class="icon-box red">
                    <i class="bi bi-x-circle"></i>
                </div>
                <h6>Rejected</h6>
                <h2 class="text-danger">{{ $rejectedTasks }}</h2>
            </div>
        </div>

        <div class="col-lg-2 col-md-4">
            <div class="stat-card">
                <div class="icon-box green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h6>Approved</h6>
                <h2 class="text-success">{{ $approvedTasks }}</h2>
            </div>
        </div>

    </div>

    <!-- Tables -->
    <div class="row mt-4 g-4">

        <!-- Table 1 -->
        <div class="col-lg-6">
            <div class="table-card">

                <div class="table-header">
                    <h5>My Upcoming Deadlines</h5>
                    <a href="#">View All</a>
                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>Task Title</th>
                                <th>Priority</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($upcomingTasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </td>

                                <td>{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ ucfirst(str_replace('_',' ',$task->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('showMyTask',$task->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    No Upcoming Tasks
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>

            </div>
        </div>

        <!-- Table 2 -->
        <div class="col-lg-6">

            <div class="table-card">

                <div class="table-header">
                    <h5>Recently Assigned Tasks</h5>
                    <a href="#">View All</a>
                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentTasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-warning">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst(str_replace('_',' ',$task->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('showMyTask',$task->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    No Recent Tasks
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <div class="footer">
        © 2025 Internship Task Tracker. All rights reserved.
    </div>

</x-layout>