<x-layout>
    <div class="container-fluid py-4">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

            <div>
                <h2 class="fw-bold mb-1">Edit Task</h2>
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

                <form action="{{ route('tasks.update',$task->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Card -->
                    <div class="card shadow-sm border-0">

                        <div class="card-body">

                            <!-- Basic Details -->
                            <h4 class="fw-semibold mb-4">
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                Basic Details
                            </h4>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Title</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title',$task->title) }}">
                                @error('title')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" rows="4" class="form-control">{{ old('description',$task->description) }}</textarea>
                                @error('description')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>

                            <hr>

                            <!-- Assignment -->
                            <h4 class="fw-semibold my-4">
                                <i class="bi bi-person text-primary me-2"></i>
                                Assignment
                            </h4>

                            <div class="row g-3 mb-4">

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Assigned Intern</label>
                                    <select name="user_id" class="form-select">
                                        @foreach($interns as $intern)
                                        <option value="{{ $intern->id }}"
                                            {{ old('user_id',$task->user_id) == $intern->id ? 'selected' : '' }}>
                                            {{ $intern->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Priority</label>
                                    <select name="priority" class="form-select">
                                        <option value="high" {{ old('priority',$task->priority)=='high' ? 'selected' : '' }}> High</option>
                                        <option value="medium" {{ old('priority',$task->priority)=='medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="low" {{ old('priority',$task->priority)=='low' ? 'selected' : '' }}>Low</option>
                                    </select>
                                    @error('priority')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Deadline</label>
                                    <input type="date" name="deadline" class="form-control" value="{{ old('deadline',$task->deadline) }}">
                                    @error('deadline')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="pending" {{ old('status',$task->status)=='pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ old('status',$task->status)=='in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="submitted" {{ old('status',$task->status)=='submitted' ? 'selected' : '' }}>Submitted</option>
                                        <option value="approved" {{ old('status',$task->status)=='approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ old('status',$task->status)=='rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    @error('status')<div class="text-danger">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <hr>

                            <!-- Attachment -->
                            <h4 class="fw-semibold my-4">
                                <i class="bi bi-paperclip text-primary me-2"></i>
                                Attachment

                            </h4>

                            <!-- Current File -->
                            @if($task->attachment)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-file-earmark fs-3 me-2"></i>
                                            {{ $task->attachment }}
                                        </div>
                                        <a href="{{ asset('uploads/tasks/'.$task->attachment) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Upload Area -->
                            <div class="border rounded text-center p-4 mb-4">
                                <i class="bi bi-cloud-upload text-secondary fs-3"></i>
                                <div class="mt-2">
                                    <input type="file" name="attachment" class="form-control">
                                </div>
                                <small class="text-muted">
                                    Not available for approved tasks
                                </small>
                            </div>

                            <hr>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-3">
                                <button type="submit" class="btn btn-primary"
                                    {{ $task->status == 'approved' ? 'disabled' : '' }}>
                                    <i class="bi bi-floppy me-2"></i>
                                    Update Task
                                </button>
                                <a href="{{ route('tasks.index') }}" class="btn btn-light border">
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