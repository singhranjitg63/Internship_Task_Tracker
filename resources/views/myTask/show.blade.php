<x-layout>

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold">Task Detail</h2>
                <p class="text-muted">
                    View assigned task details and progress
                </p>
            </div>

            <div>

                <a href="{{ route('tasks.myTasks') }}"
                    class="btn btn-outline-secondary">

                    Back To My Tasks

                </a>

                @if($task->status != 'approved')

                <a href="{{ route('submissions.create',$task->id) }}"
                    class="btn btn-primary">

                    Submit Task

                </a>

                @endif

            </div>

        </div>

        <div class="alert alert-primary">

            You are viewing a task assigned to you.

        </div>

        <div class="row">

            <div class="col-lg-8">

                <div class="card mb-4">

                    <div class="card-body">

                        <h4 class="mb-4">
                            Task Information
                        </h4>

                        <h3>
                            {{ $task->title }}
                        </h3>

                        <p>
                            {{ $task->description }}
                        </p>

                        <div class="row">

                            <div class="col-md-3">
                                <strong>Priority</strong><br>

                                <span class="badge bg-danger">
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </div>

                            <div class="col-md-3">
                                <strong>Deadline</strong><br>

                                {{ $task->deadline }}
                            </div>

                            <div class="col-md-3">
                                <strong>Status</strong><br>

                                <span class="badge bg-primary">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>

                            <div class="col-md-3">

                                <strong>Attachment</strong><br>

                                @if($task->attachment)

                                <a href="{{ asset('uploads/tasks/'.$task->attachment) }}"
                                    target="_blank">

                                    Download

                                </a>

                                @else

                                N/A

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Comments --}}

                <div class="card">

                    <div class="card-body">

                        <h4 class="mb-4">

                            Comments / Discussion

                        </h4>

                        @forelse($task->comments as $comment)

                        <div class="border-bottom mb-3 pb-2">

                            <strong>

                                {{ $comment->user->name }}

                            </strong>

                            <br>

                            {{ $comment->comment }}

                            <br>

                            <small class="text-muted">

                                {{ $comment->created_at->format('d M Y h:i A') }}

                            </small>

                        </div>

                        @empty

                        <p>No comments found.</p>

                        @endforelse

                        <form action="#" method="POST">

                            @csrf

                            <textarea
                                name="comment"
                                rows="3"
                                class="form-control mb-3"
                                placeholder="Write comment"></textarea>

                            <button
                                class="btn btn-primary">

                                Submit Comment

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card mb-4">

                    <div class="card-body">

                        <h4>
                            Task Action
                        </h4>

                        <p>

                            Current Status

                        </p>

                        <span class="badge bg-primary">

                            {{ ucfirst($task->status) }}

                        </span>

                        <hr>

                        @if($task->status == 'pending')

                        <button
                            class="btn btn-warning w-100">

                            Start

                        </button>

                        @elseif($task->status == 'in_progress')

                        <a href="{{ route('submissions.create',$task->id) }}"
                            class="btn btn-primary w-100">

                            Submit Task

                        </a>

                        @elseif($task->status == 'submitted')

                        <a href="#"
                            class="btn btn-info w-100">

                            View Submission

                        </a>

                        @endif

                    </div>

                </div>

                <div class="card">

                    <div class="card-body">

                        <h4>

                            Submission History

                        </h4>

                        @forelse($task->submissions as $submission)

                        <div class="border-bottom mb-3 pb-2">

                            <strong>

                                {{ $submission->submission_file }}

                            </strong>

                            <br>

                            <small>

                                {{ $submission->submitted_at }}
                            </small>

                        </div>

                        @empty

                        <p>No submissions yet.</p>

                        @endforelse

                    </div>

                </div>
                @if($task->latestReview)

                <div class="card mt-4">

                    <div class="card-header">

                        <h5 class="mb-0">
                            Review Result
                        </h5>

                    </div>

                    <div class="card-body">

                        <p>
                            <strong>Status:</strong>

                            @if($task->latestReview->status == 'approved')

                            <span class="badge bg-success">
                                Approved
                            </span>

                            @else

                            <span class="badge bg-danger">
                                Rejected
                            </span>

                            @endif
                        </p>

                        @if($task->latestReview->review_comment)

                        <p>

                            <strong>Review Comment:</strong>

                            <br>

                            {{ $task->latestReview->review_comment }}

                        </p>

                        @endif

                        @if($task->latestReview->status == 'rejected')

                        <div class="alert alert-danger mb-0">

                            <strong>Rejection Reason:</strong>

                            <br>

                            {{ $task->latestReview->rejection_reason }}

                        </div>

                        @endif

                    </div>

                </div>

                @endif
            </div>

        </div>

    </div>

</x-layout>