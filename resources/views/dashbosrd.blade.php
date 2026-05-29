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
                    <h2 class="text-primary">18</h2>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <div class="stat-card">
                    <div class="icon-box orange">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h6>Pending Tasks</h6>
                    <h2 class="text-warning">5</h2>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <div class="stat-card">
                    <div class="icon-box purple">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <h6>In Progress</h6>
                    <h2 class="text-info">6</h2>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <div class="stat-card">
                    <div class="icon-box cyan">
                        <i class="bi bi-send"></i>
                    </div>
                    <h6>Submitted</h6>
                    <h2 class="text-info">3</h2>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <div class="stat-card">
                    <div class="icon-box red">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <h6>Rejected</h6>
                    <h2 class="text-danger">2</h2>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <div class="stat-card">
                    <div class="icon-box green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h6>Approved</h6>
                    <h2 class="text-success">2</h2>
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

                                <tr>
                                    <td>API Integration</td>
                                    <td><span class="badge bg-danger-subtle text-danger">High</span></td>
                                    <td>May 28</td>
                                    <td><span class="badge bg-primary-subtle text-primary">In Progress</span></td>
                                    <td><button class="btn btn-outline-primary btn-sm">View</button></td>
                                </tr>

                                <tr>
                                    <td>Responsive Design</td>
                                    <td><span class="badge bg-warning-subtle text-warning">Medium</span></td>
                                    <td>May 30</td>
                                    <td><span class="badge bg-warning-subtle text-warning">Pending</span></td>
                                    <td><button class="btn btn-primary btn-sm">Start</button></td>
                                </tr>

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

                                <tr>
                                    <td>User Authentication</td>
                                    <td>May 20</td>
                                    <td><span class="badge bg-danger-subtle text-danger">High</span></td>
                                    <td><span class="badge bg-primary-subtle text-primary">Progress</span></td>
                                    <td><button class="btn btn-outline-primary btn-sm">View</button></td>
                                </tr>

                                <tr>
                                    <td>Database Design</td>
                                    <td>May 19</td>
                                    <td><span class="badge bg-warning-subtle text-warning">Medium</span></td>
                                    <td><span class="badge bg-success-subtle text-success">Approved</span></td>
                                    <td><button class="btn btn-outline-primary btn-sm">View</button></td>
                                </tr>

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