<x-layout>

    <div class="container-fluid py-4">

        <h2 class="fw-bold mb-4">
            My Submissions
        </h2>

        <div class="card">

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <thead>

                        <tr>
                            <th>Task</th>
                            <th>Submission Note</th>
                            <th>File</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th>Rejection Reason</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($submissions as $submission)

                        <tr>

                            <td>
                                {{ $submission->task->title }}
                            </td>

                            <td>
                                {{ Str::limit($submission->submission_note,50) }}
                            </td>

                            <td>

                                @if($submission->submission_file)

                                <a href="{{ asset('uploads/submissions/'.$submission->submission_file) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-outline-primary">

                                    Download

                                </a>

                                @else

                                N/A

                                @endif

                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d M Y h:i A') }}
                            </td>

                            <td>

                                @if($submission->task->status == 'approved')

                                <span class="badge bg-success">
                                    Approved
                                </span>

                                @elseif($submission->task->status == 'rejected')

                                <span class="badge bg-danger">
                                    Rejected
                                </span>

                                @elseif($submission->task->status == 'submitted')

                                <span class="badge bg-warning text-dark">
                                    Under Review
                                </span>

                                @else

                                <span class="badge bg-secondary">
                                    {{ ucfirst($submission->task->status) }}
                                </span>

                                @endif

                            </td>

                            <td>

                                @if(
                                $submission->task->status == 'rejected' &&
                                $submission->task->latestReview
                                )

                                <span class="text-danger">

                                    {{ $submission->task->latestReview->rejection_reason }}

                                </span>

                                @else

                                N/A

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('submissions.show',$submission->id) }}"
                                    class="btn btn-primary btn-sm">

                                    View Detail

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                No submissions found.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

                {{ $submissions->links() }}

            </div>

        </div>

    </div>

</x-layout>