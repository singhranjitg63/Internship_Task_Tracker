<x-layout>
    <div class="page-header">

        <div>
            <h1>Tasks</h1>
            <p>View, search and manage all tasks assigned to interns.</p>
        </div>

        <a class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Create Task
        </a>

    </div>

    <!-- Filter -->

    <div class="filter-card">

        <div class="row g-4">

            <div class="col-lg-3">

                <div class="filter-label">
                    Search by title
                </div>

                <div class="search-input">

                    <input type="text"
                        class="form-control"
                        placeholder="Search task title...">

                    <i class="bi bi-search"></i>

                </div>

            </div>

            <div class="col-lg-2">

                <div class="filter-label">
                    Status
                </div>

                <select class="form-select">
                    <option>All Statuses</option>
                </select>

            </div>

            <div class="col-lg-2">

                <div class="filter-label">
                    Priority
                </div>

                <select class="form-select">
                    <option>All Priorities</option>
                </select>

            </div>

            <div class="col-lg-2">

                <div class="filter-label">
                    Assigned Intern
                </div>

                <select class="form-select">
                    <option>All Interns</option>
                </select>

            </div>

            <div class="col-lg-3">

                <div class="filter-label">
                    Deadline
                </div>

                <input type="text"
                    class="form-control"
                    placeholder="DD/MM/YYYY">

            </div>

            <div class="col-lg-6">

                <div class="filter-label">
                    Overdue Tasks
                </div>

                <div class="form-check mt-2">

                    <input class="form-check-input"
                        type="checkbox">

                    <label class="form-check-label checkbox-label">
                        Show overdue only
                    </label>

                </div>

            </div>

            <div class="col-lg-6 text-end">

                <button class="btn btn-outline-secondary btn-filter me-2">
                    <i class="bi bi-arrow-repeat"></i>
                    Reset Filters
                </button>

                <button class="btn btn-primary btn-filter">
                    <i class="bi bi-funnel"></i>
                    Apply Filters
                </button>

            </div>

        </div>

    </div>

    <!-- Table -->

    <div class="table-card">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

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

                    <tr>

                        <td>1</td>

                        <td>Design Homepage UI</td>

                        <td>

                            <div class="user-box">

                                <img src="https://i.pravatar.cc/100?img=15">

                                Rahul Sharma

                            </div>

                        </td>

                        <td>
                            <span class="badge-custom high">
                                High
                            </span>
                        </td>

                        <td>
                            <span class="overdue">
                                25 May 2025 <br>
                                (Overdue)
                            </span>
                        </td>

                        <td>
                            <span class="badge-custom progress-status">
                                In Progress
                            </span>
                        </td>

                        <td>
                            <i class="bi bi-paperclip"></i>
                        </td>

                        <td>

                            <button class="btn btn-outline-primary action-btn">
                                <i class="bi bi-eye"></i> View
                            </button>

                            <button class="btn btn-outline-warning action-btn">
                                <i class="bi bi-pencil"></i> Edit
                            </button>

                            <button class="btn btn-outline-danger action-btn">
                                <i class="bi bi-trash"></i>
                            </button>

                        </td>

                    </tr>

                    <tr>

                        <td>2</td>

                        <td>API Integration for Tasks</td>

                        <td>

                            <div class="user-box">

                                <img src="https://i.pravatar.cc/100?img=5">

                                Priya Singh

                            </div>

                        </td>

                        <td>
                            <span class="badge-custom medium">
                                Medium
                            </span>
                        </td>

                        <td>30 May 2025</td>

                        <td>
                            <span class="badge-custom pending-status">
                                Pending
                            </span>
                        </td>

                        <td>
                            <i class="bi bi-paperclip"></i>
                        </td>

                        <td>

                            <button class="btn btn-outline-primary action-btn">
                                <i class="bi bi-eye"></i> View
                            </button>

                            <button class="btn btn-outline-warning action-btn">
                                <i class="bi bi-pencil"></i> Edit
                            </button>

                            <button class="btn btn-outline-danger action-btn">
                                <i class="bi bi-trash"></i>
                            </button>

                        </td>

                    </tr>

                    <tr>

                        <td>3</td>

                        <td>User Profile Module</td>

                        <td>

                            <div class="user-box">

                                <img src="https://i.pravatar.cc/100?img=12">

                                Aman Verma

                            </div>

                        </td>

                        <td>
                            <span class="badge-custom high">
                                High
                            </span>
                        </td>

                        <td>28 May 2025</td>

                        <td>
                            <span class="badge-custom submitted-status">
                                Submitted
                            </span>
                        </td>

                        <td>
                            <i class="bi bi-paperclip"></i>
                        </td>

                        <td>

                            <button class="btn btn-outline-primary action-btn">
                                <i class="bi bi-eye"></i> View
                            </button>

                            <button class="btn btn-outline-success action-btn">
                                <i class="bi bi-check-circle"></i> Review
                            </button>

                            <button class="btn btn-outline-danger action-btn">
                                <i class="bi bi-trash"></i>
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Footer -->

        <div class="footer-row">

            <div>
                Showing 1 to 8 of 24 tasks
            </div>

            <div class="d-flex align-items-center gap-3">

                <select class="form-select" style="width:140px;">
                    <option>10 per page</option>
                </select>

                <ul class="pagination m-0">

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

    <!-- Footer -->

    <div class="footer">
        © 2025 Internship Task Tracker. All rights reserved.
    </div>
</x-layout>