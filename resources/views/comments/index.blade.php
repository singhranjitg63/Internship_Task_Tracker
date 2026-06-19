<x-layout>

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold">Task Discussion</h2>
                <p class="text-muted">
                    Communicate on a task through comments
                </p>
            </div>

            @if(auth()->user()->isTeamLead())

            <a href="{{ route('tasks.view',$task->id) }}"
                class="btn btn-outline-secondary">

                Back To Task

            </a>

            @else

            <a href="{{ route('showMyTask',$task->id) }}"
                class="btn btn-outline-secondary">

                Back To Task

            </a>

            @endif

        </div>

        <!-- Task Info -->

        <div class="card mb-4">

            <div class="card-body">

                <h4>{{ $task->title }}</h4>

                <p class="mb-1">
                    Assigned Intern:
                    <strong>
                        {{ $task->intern->name ?? 'N/A' }}
                    </strong>
                </p>

                <span class="badge bg-danger">
                    {{ ucfirst($task->priority) }}
                </span>

            </div>

        </div>

        <!-- Comments -->

        <div class="card">

            <div class="card-header">

                <h5 class="mb-0">
                    Comments
                </h5>

            </div>

            <div class="card-body">

                @forelse($comments as $comment)

                <div class="border-bottom pb-3 mb-3">

                    <div class="d-flex justify-content-between">

                        <div>

                            <strong>
                                {{ $comment->user->name }}
                            </strong>

                            <span class="badge bg-primary">
                                {{ $comment->user->role->role_name }}
                            </span>

                        </div>

                        <small class="text-muted">

                            {{ $comment->created_at->format('d M Y h:i A') }}

                        </small>

                    </div>

                    <p class="mt-2 mb-0">
                        {{ $comment->comment }}
                    </p>

                </div>

                @empty

                <div class="alert alert-info">
                    No comments yet.
                </div>

                @endforelse

                <form action="{{ route('comments.store', $task) }}" method="POST">
                  @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Add Comment
                        </label>

                        <textarea
                            name="comment"
                            rows="4"
                            class="form-control"
                            maxlength="1000"
                            required></textarea>

                        @error('comment')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror

                    </div>

                    <div class="d-flex justify-content-end">

                        <button
                            class="btn btn-primary">

                            Submit Comment

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layout>