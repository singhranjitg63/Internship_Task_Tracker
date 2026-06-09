<x-layout>

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="fw-bold">Submit Task</h1>
            <p class="text-muted mb-0">
                Upload your completed work for review
            </p>
        </div>

        <a href="{{ route('tasks.view', $task->id) }}"
            class="btn btn-outline-primary">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Task Detail

        </a>

    </div>

    <div class="row">

        <!-- Left Content -->
        <div class="col-lg-9">

            <!-- Rejected Alert -->
            <div class="alert alert-danger">

                <div class="d-flex">

                    <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>

                    <div>

                        <h5 class="mb-1">
                            Previous submission was rejected
                        </h5>

                        <p class="mb-0">
                            Please add server-side validation, improve error handling,
                            and update the API documentation before resubmitting.
                        </p>

                    </div>

                </div>

            </div>

            <!-- Task Summary -->
            <div class="card shadow-sm mb-4">

                <div class="card-body">

                    <h4 class="mb-4">
                        Task Summary
                    </h4>

                    <div class="row text-center g-3 mb-4">

                        <div class="col-md">
                            <small class="text-muted d-block">
                                Task Title
                            </small>

                            <strong>
                                Build Task Listing API
                            </strong>
                        </div>

                        <div class="col-md">

                            <small class="text-muted d-block">
                                Priority
                            </small>

                            <span class="badge bg-danger">
                                High
                            </span>

                        </div>

                        <div class="col-md">

                            <small class="text-muted d-block">
                                Deadline
                            </small>

                            <strong>
                                May 30, 2025
                            </strong>

                        </div>

                        <div class="col-md">

                            <small class="text-muted d-block">
                                Current Status
                            </small>

                            <span class="badge bg-danger">
                                Rejected
                            </span>

                        </div>

                        <div class="col-md">

                            <small class="text-muted d-block">
                                Assigned Date
                            </small>

                            <strong>
                                May 20, 2025
                            </strong>

                        </div>

                    </div>

                    <p class="text-muted">

                        Build a RESTful API to fetch and manage tasks with pagination,
                        filtering, and sorting. The API should include proper
                        authentication, request validation, and standardized error responses.

                    </p>

                    <a href="#" class="text-decoration-none">

                        <i class="bi bi-paperclip me-2"></i>

                        task-requirements.pdf

                    </a>

                </div>

            </div>

            <!-- Submission Form -->
            <div class="card shadow-sm">

                <div class="card-body">

                    <h4 class="mb-4">
                        Submission Form
                    </h4>

                    <form action="{{ route('submissions.store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <!-- Note -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Submission Note
                                <span class="text-danger">*</span>

                            </label>

                            <textarea name="submission_note"
                                rows="5"
                                class="form-control"
                                placeholder="Write your submission note here...">{{ old('submission_note') }}</textarea>

                            @error('submission_note')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                            @enderror

                        </div>

                        <!-- File Upload -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Submission File
                                <span class="text-danger">*</span>

                            </label>

                            <input type="file"
                                name="submission_file"
                                class="form-control">

                            <small class="text-muted">

                                Allowed file types:
                                pdf, doc, docx, zip, png, jpg

                            </small>

                            @error('submission_file')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        <!-- Existing File -->
                        <div class="border rounded p-3 mb-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <div class="d-flex align-items-center">

                                    <i class="bi bi-file-earmark-zip fs-2 me-3"></i>

                                    <div>

                                        <div class="fw-semibold">
                                            task-listing-api-submission.zip
                                        </div>

                                        <small class="text-muted">
                                            2.45 MB
                                        </small>

                                    </div>

                                </div>

                                <button type="button"
                                    class="btn btn-outline-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </div>

                        </div>

                        <p class="text-muted small">

                            Submitted date will be saved automatically when you submit.

                        </p>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('tasks.view', $task->id) }}"
                                class="btn btn-outline-secondary">

                                Cancel

                            </a>

                            <button type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-send me-2"></i>

                                Submit Task

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <!-- Right Sidebar -->
        <div class="col-lg-3">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h4 class="mb-4">
                        Submission Rules
                    </h4>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item">
                            Task must belong to the logged-in intern
                        </li>

                        <li class="list-group-item">
                            Submission note is required
                        </li>

                        <li class="list-group-item">
                            Submission file is required
                        </li>

                        <li class="list-group-item">
                            Allowed formats:
                            pdf, doc, docx, zip, png, jpg
                        </li>

                        <li class="list-group-item">
                            After approval, the task becomes read-only
                        </li>

                    </ul>

                    <div class="alert alert-primary mt-4 mb-0">

                        <i class="bi bi-info-circle-fill me-2"></i>

                        Make sure your submission meets all the
                        requirements before submitting for review.

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer -->
    <div class="text-center text-muted mt-4">

        © 2025 Internship Task Tracker. All rights reserved.

    </div>

</div>

</x-layout>