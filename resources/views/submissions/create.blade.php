<x-layout>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="fw-bold mb-1">Submit Task</h1>
            <p class="text-muted mb-0">
                Upload your completed work for review
            </p>
        </div>

        <a href="{{ route('showMyTask',$task->id) }}"
            class="btn btn-outline-primary">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Task Detail

        </a>

    </div>

    <div class="row g-4">

        <div class="col-lg-9">

            {{-- Rejected Alert --}}
            @if($lastSubmission && $lastSubmission->rejection_reason)

            <div class="card mb-3">
                <div class="card-body">

                    <div class="alert alert-danger mb-0">

                        <h6 class="fw-bold">
                            Previous Submission Was Rejected
                        </h6>

                        <p class="mb-0">
                            {{ $lastSubmission->rejection_reason }}
                        </p>

                    </div>

                </div>
            </div>

            @endif

            {{-- Task Summary --}}
            <div class="card mb-3">

                <div class="card-body">

                    <h4 class="fw-bold mb-4">
                        Task Summary
                    </h4>

                    <div class="row text-center mb-4">

                        <div class="col-md-3">

                            <small class="text-muted d-block">
                                Task Title
                            </small>

                            <h5 class="fw-bold">
                                {{ $task->title }}
                            </h5>

                        </div>

                        <div class="col-md-2">

                            <small class="text-muted d-block">
                                Priority
                            </small>

                            @if($task->priority == 'high')
                                <span class="badge bg-danger">High</span>
                            @elseif($task->priority == 'medium')
                                <span class="badge bg-warning text-dark">Medium</span>
                            @else
                                <span class="badge bg-success">Low</span>
                            @endif

                        </div>

                        <div class="col-md-2">

                            <small class="text-muted d-block">
                                Deadline
                            </small>

                            <h6 class="fw-bold">
                                {{ \Carbon\Carbon::parse($task->deadline)->format('M d, Y') }}
                            </h6>

                        </div>

                        <div class="col-md-2">

                            <small class="text-muted d-block">
                                Status
                            </small>

                            <span class="badge bg-primary">
                                {{ ucfirst(str_replace('_',' ',$task->status)) }}
                            </span>

                        </div>

                        <div class="col-md-3">

                            <small class="text-muted d-block">
                                Assigned Date
                            </small>

                            <h6 class="fw-bold">
                                {{ $task->created_at->format('M d, Y') }}
                            </h6>

                        </div>

                    </div>

                    <hr>

                    <p>
                        {{ $task->description }}
                    </p>

                    @if($task->attachment)

                    <a href="{{ asset('uploads/tasks/'.$task->attachment) }}"
                        target="_blank"
                        class="text-decoration-none">

                        <i class="bi bi-paperclip"></i>
                        {{ $task->attachment }}

                    </a>

                    @endif

                </div>

            </div>

            {{-- Submission Form --}}
            <div class="card">

                <div class="card-body">

                    <h4 class="fw-bold mb-4">
                        Submission Form
                    </h4>

                    <form action="{{ route('submissions.store',$task->id) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Submission Note
                                <span class="text-danger">*</span>

                            </label>

                            <textarea
                                name="submission_note"
                                rows="5"
                                class="form-control">{{ old('submission_note') }}</textarea>

                            @error('submission_note')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Submission File
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="file"
                                name="submission_file"
                                class="form-control">

                            @error('submission_file')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                            @enderror

                            <small class="text-muted">
                                Allowed:
                                pdf, doc, docx, zip, png, jpg
                            </small>

                        </div>

                        {{-- Previous Submission --}}
                        @if($lastSubmission)

                        <div class="card mb-4">

                            <div class="card-body">

                                <h6 class="mb-3">
                                    Previous Submission
                                </h6>

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <strong>
                                            {{ $lastSubmission->submission_file }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            Submitted:
                                            {{ \Carbon\Carbon::parse($lastSubmission->submitted_at)->format('d M Y h:i A') }}

                                        </small>

                                    </div>

                                    <a href="{{ asset('uploads/submissions/'.$lastSubmission->submission_file) }}"
                                        target="_blank"
                                        class="btn btn-outline-primary btn-sm">

                                        Download

                                    </a>

                                </div>

                            </div>

                        </div>

                        @endif

                        <p class="text-muted">
                            Submitted date will be saved automatically.
                        </p>

                        <div class="d-flex justify-content-end gap-2">

                            <button type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-send me-2"></i>
                                Submit Task

                            </button>

                            <a href="{{ route('showMyTask',$task->id) }}"
                                class="btn btn-outline-secondary">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        {{-- Right Sidebar --}}
        <div class="col-lg-3">

            <div class="card">

                <div class="card-body">

                    <h4 class="fw-bold mb-4">
                        Submission Rules
                    </h4>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item">
                            Task must belong to logged-in intern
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
                            Approved tasks become read-only
                        </li>

                    </ul>

                    <div class="alert alert-primary mt-4 mb-0">

                        Make sure your submission meets all requirements before submitting.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</x-layout>