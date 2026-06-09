<x-layout>

    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

            <div>
                <h2 class="fw-bold mb-1">Create Task</h2>
                <p class="text-secondary mb-0">
                    Create and assign a new task to an active intern
                </p>
            </div>

            <a href="{{ route('tasks.index') }}"
                class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Tasks
            </a>

        </div>

        <div class="row g-4">

            <!-- Left Content -->
            <div class="col-lg-9">

                <form action="{{ route('tasks.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <!-- Basic Details -->
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-white">
                            <h4 class="mb-0">
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                Basic Details
                            </h4>
                        </div>

                        <div class="card-body">

                            <div class="row g-3">

                                <div class="col-md-5">

                                    <label class="form-label fw-semibold">
                                        Title <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                        name="title"
                                        value="{{ old('title') }}"
                                        class="form-control @error('title') is-invalid @enderror"
                                        placeholder="e.g. Design a landing page">

                                    @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror

                                </div>

                                <div class="col-md-7">

                                    <label class="form-label fw-semibold">
                                        Description <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="description"
                                        rows="4"
                                        class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Provide task details">{{ old('description') }}</textarea>

                                    @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Assignment -->
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-white">
                            <h4 class="mb-0">
                                <i class="bi bi-people text-primary me-2"></i>
                                Assignment
                            </h4>
                        </div>

                        <div class="card-body">

                            <div class="row g-3">

                                <div class="col-md-4">

                                    <label class="form-label fw-semibold">
                                        Assigned Intern
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="user_id"
                                        class="form-select @error('user_id') is-invalid @enderror">

                                        <option value="">Select Intern</option>

                                        @foreach($interns as $intern)

                                        <option value="{{ $intern->id }}"
                                            {{ old('user_id') == $intern->id ? 'selected' : '' }}>

                                            {{ $intern->name }}

                                        </option>

                                        @endforeach

                                    </select>

                                    @error('user_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror

                                </div>

                                <div class="col-md-3">

                                    <label class="form-label fw-semibold">
                                        Priority
                                    </label>

                                    <select name="priority"
                                        class="form-select">

                                        <option value="low">Low</option>

                                        <option value="medium"
                                            selected>

                                            Medium

                                        </option>

                                        <option value="high">High</option>

                                    </select>

                                </div>

                                <div class="col-md-5">

                                    <label class="form-label fw-semibold">
                                        Deadline
                                    </label>

                                    <input type="date"
                                        name="deadline"
                                        value="{{ old('deadline') }}"
                                        min="{{ date('Y-m-d') }}"
                                        class="form-control @error('deadline') is-invalid @enderror">

                                    @error('deadline')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror

                                </div>

                                <div class="col-md-4">

                                    <label class="form-label fw-semibold">
                                        Status
                                    </label>

                                    <select name="status"
                                        class="form-select">

                                        <option value="pending">Pending</option>

                                        <option value="in_progress">
                                            In Progress
                                        </option>

                                        <option value="submitted">
                                            Submitted
                                        </option>

                                        <option value="approved">
                                            Approved
                                        </option>

                                        <option value="rejected">
                                            Rejected
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Attachment -->
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-white">
                            <h4 class="mb-0">
                                <i class="bi bi-paperclip text-primary me-2"></i>
                                Attachment
                            </h4>
                        </div>

                        <div class="card-body text-center">

                            <div class="border rounded p-5">

                                <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>

                                <p class="my-3">
                                    Drag and drop a file here, or
                                </p>

                                <input type="file"
                                    name="attachment"
                                    class="form-control">

                                @error('attachment')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                                @enderror
                            </div>

                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-3">

                        <button type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-floppy me-2"></i>

                            Save Task

                        </button>

                        <a href="{{ route('tasks.index') }}"
                            class="btn btn-outline-secondary">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

            <!-- Right Sidebar -->
            <div class="col-lg-3">

                <div class="card shadow-sm">

                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Form Notes
                        </h5>
                    </div>

                    <div class="card-body">

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                <i class="bi bi-person me-2 text-primary"></i>
                                Assigned intern must be active
                            </li>

                            <li class="list-group-item">
                                <i class="bi bi-calendar-event me-2 text-primary"></i>
                                Deadline must be today or a future date
                            </li>

                            <li class="list-group-item">
                                <i class="bi bi-paperclip me-2 text-primary"></i>
                                Attachment is optional
                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>