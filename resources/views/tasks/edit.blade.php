<x-layout>

    <div class="container-fluid py-4">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

            <div>
                <h1 class="fw-bold mb-1">Edit Task</h1>
                <p class="text-secondary mb-0">
                    Update task details before approval
                </p>
            </div>

            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Tasks
            </a>

        </div>

        <div class="row g-4">

            <!-- Main Content -->
            <div class="col-lg-9">

                <!-- Alert -->
                <div class="alert alert-primary d-flex align-items-center mb-4">

                    <i class="bi bi-info-circle-fill me-3"></i>

                    <strong>
                        Approved tasks cannot be edited.
                    </strong>

                </div>

                <form>

                    <!-- Card -->
                    <div class="card shadow-sm border-0">

                        <div class="card-body">

                            <!-- Basic Details -->
                            <h4 class="fw-semibold mb-4">
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                Basic Details
                            </h4>

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Title
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="API Integration for Tasks">

                            </div>

                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Description
                                </label>

                                <textarea
                                    rows="4"
                                    class="form-control">Build and integrate task management APIs for listing, creating, and updating internship tasks. Ensure validation, proper response messages, and authentication handling.</textarea>

                            </div>

                            <hr>

                            <!-- Assignment -->
                            <h4 class="fw-semibold my-4">
                                <i class="bi bi-person text-primary me-2"></i>
                                Assignment
                            </h4>

                            <div class="row g-3 mb-4">

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">
                                        Assigned Intern
                                    </label>

                                    <select class="form-select">
                                        <option selected>
                                            Rahul Sharma
                                        </option>
                                    </select>

                                </div>

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">
                                        Priority
                                    </label>

                                    <select class="form-select">
                                        <option selected>
                                            High
                                        </option>
                                        <option>Medium</option>
                                        <option>Low</option>
                                    </select>

                                </div>

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">
                                        Deadline
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        value="2025-05-30">

                                </div>

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">
                                        Status
                                    </label>

                                    <select class="form-select">
                                        <option selected>
                                            Approved
                                        </option>
                                        <option>Pending</option>
                                        <option>Rejected</option>
                                    </select>

                                </div>

                            </div>

                            <hr>

                            <!-- Attachment -->
                            <h4 class="fw-semibold my-4">
                                <i class="bi bi-paperclip text-primary me-2"></i>
                                Attachment
                            </h4>

                            <!-- Current File -->
                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                                        <div class="d-flex align-items-center">

                                            <i class="bi bi-file-earmark-pdf text-danger fs-1 me-3"></i>

                                            <div>

                                                <div class="fw-semibold">
                                                    api-task-specification.pdf
                                                </div>

                                                <small class="text-muted">
                                                    246 KB · Uploaded on May 20, 2025
                                                </small>

                                            </div>

                                        </div>

                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary btn-sm">

                                            <i class="bi bi-download"></i>

                                        </button>

                                    </div>

                                </div>

                            </div>

                            <!-- Upload Area -->
                            <div class="border rounded text-center p-4 mb-4">

                                <i class="bi bi-cloud-upload text-secondary fs-3"></i>

                                <div class="mt-2">

                                    <input
                                        type="file"
                                        class="form-control">

                                </div>

                                <small class="text-muted">
                                    Not available for approved tasks
                                </small>

                            </div>

                            <hr>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-3">

                                <button
                                    type="submit"
                                    class="btn btn-secondary"
                                    disabled>

                                    <i class="bi bi-floppy me-2"></i>
                                    Update Task

                                </button>

                                <a href="{{ route('tasks.index') }}"
                                    class="btn btn-light border">

                                    Cancel

                                </a>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        <h5 class="fw-semibold mb-4">
                            <i class="bi bi-info-circle-fill text-primary me-2"></i>
                            Task Status Notes
                        </h5>

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item px-0">
                                <i class="bi bi-lock text-primary me-2"></i>
                                Approved tasks are read-only
                            </li>

                            <li class="list-group-item px-0">
                                <i class="bi bi-pencil text-primary me-2"></i>
                                Only pending or rejected tasks can be updated
                            </li>

                            <li class="list-group-item px-0">
                                <i class="bi bi-clock-history text-primary me-2"></i>
                                Review history is preserved
                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>