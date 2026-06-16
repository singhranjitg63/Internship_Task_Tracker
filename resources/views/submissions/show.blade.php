<x-layout>

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">
                    Submission Detail
                </h2>

                <p class="text-muted">
                    View submitted task information
                </p>

            </div>

            <a href="{{ route('tasks.view', $submission->task->id) }}"
                class="btn btn-outline-primary">

                <i class="bi bi-arrow-left"></i>
                Back To Task

            </a>

        </div>

        <div class="row">

            <div class="col-lg-8">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header bg-white">

                        <h5 class="mb-0">
                            Submission Information
                        </h5>

                    </div>

                    <div class="card-body">

                        <table class="table">

                            <tr>

                                <th width="220">
                                    Task Title
                                </th>

                                <td>
                                    {{ $submission->task->title }}
                                </td>

                            </tr>

                            <tr>

                                <th>
                                    Submitted By
                                </th>

                                <td>
                                    {{ $submission->user->name }}
                                </td>

                            </tr>

                            <tr>

                                <th>
                                    Submission Note
                                </th>

                                <td>
                                    {{ $submission->submission_note }}
                                </td>

                            </tr>

                            <tr>

                                <th>
                                    Submitted File
                                </th>

                                <td>

                                    @if($submission->submission_file)

                                    <a href="{{ asset('uploads/submissions/' . $submission->submission_file) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-download"></i>
                                        Download File

                                    </a>

                                    @else

                                    <span class="text-muted">
                                        No File Uploaded
                                    </span>

                                    @endif

                                </td>

                            </tr>

                            <tr>

                                <th>
                                    Submitted Date
                                </th>

                                <td>

                                    {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d M Y h:i A') }}

                                </td>

                            </tr>

                            <tr>

                                <th>
                                    Current Status
                                </th>

                                <td>

                                    @if($submission->task->status == 'Approved')

                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                    @elseif($submission->task->status == 'Rejected')

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                    @elseif($submission->task->status == 'Submitted')

                                    <span class="badge bg-warning text-dark">
                                        Submitted
                                    </span>

                                    @else

                                    <span class="badge bg-primary">
                                        {{ $submission->task->status }}
                                    </span>

                                    @endif

                                </td>

                            </tr>

                        </table>

                    </div>

                </div>

                <!-- Review Section -->

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white">

                        <h5 class="mb-0">
                            Review Result
                        </h5>

                    </div>

                    <div class="card-body">

                        <table class="table">

                            <tr>

                                <th width="220">
                                    Review Status
                                </th>

                                <td>

                                    {{ $submission->task->status }}

                                </td>

                            </tr>

                            <tr>

                                <th>
                                    Rejection Reason
                                </th>

                                <td>

                                    {{ $submission->task->latestReview->rejection_reason ?? 'N/A'}}

                                </td>

                            </tr>

                        </table>

                    </div>

                </div>

            </div>

            <!-- Right Side -->

            <div class="col-lg-4">

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white">

                        <h5>
                            Task Summary
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="mb-3">

                            <strong>
                                Priority:
                            </strong>

                            {{ $submission->task->priority }}

                        </div>

                        <div class="mb-3">

                            <strong>
                                Deadline:
                            </strong>

                            {{ \Carbon\Carbon::parse($submission->task->deadline)->format('d M Y') }}

                        </div>

                        <div>

                            <strong>
                                Task Status:
                            </strong>

                            {{ $submission->task->status }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>