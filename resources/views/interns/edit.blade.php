<x-layout>

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>

            <h1 class="fw-bold mb-1">
                Edit Intern
            </h1>

            <p class="text-secondary mb-0">
                Update intern account and profile
            </p>

        </div>

        <a href="{{ route('internsListing') }}"
            class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>

            Back to Interns

        </a>

    </div>

    <!-- Validation Errors -->
    @if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif

    <!-- Content Row -->
    <div class="row g-4">

        <!-- Left Form -->
        <div class="col-xl-9">

            <div class="card border-0 shadow-sm">

                <!-- Card Header -->
                <div class="card-header bg-white border-bottom py-3 px-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                            style="width:50px; height:50px;">

                            <i class="bi bi-pencil-square fs-5"></i>

                        </div>

                        <div>

                            <h4 class="mb-0 fw-semibold">
                                Intern Information
                            </h4>

                        </div>

                    </div>

                </div>

                <!-- Form -->
                <div class="card-body p-4">

                    <form action="{{ route('interns.update', $intern->id) }}"
                        method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row g-4">

                            <!-- Name -->
                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                    name="name"
                                    value="{{ old('name', $intern->name) }}"
                                    class="form-control"
                                    placeholder="e.g. John Doe">

                            </div>

                            <!-- Email -->
                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Email
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="email"
                                    name="email"
                                    value="{{ old('email', $intern->email) }}"
                                    class="form-control"
                                    placeholder="e.g. john.doe@example.com">

                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Phone
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                    name="phone"
                                    value="{{ old('phone', $intern->profile->phone ?? '') }}"
                                    class="form-control"
                                    placeholder="e.g. +1 987 654 3210">

                            </div>

                            <!-- Joining Date -->
                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Joining Date
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">

                                    <input type="date"
                                        name="joining_date"
                                        value="{{ old('joining_date', $intern->profile->joining_date ?? '') }}"
                                        class="form-control">

                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-calendar"></i>
                                    </span>

                                </div>

                            </div>

                            <!-- Profile Image -->
                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Profile Image
                                </label>

                                <input type="file"
                                    name="image"
                                    class="form-control">

                            </div>
                            @if(optional($intern->profile)->image)

                            <div class="mt-2">

                                <img src="{{ asset('uploads/interns/' . $intern->profile->image) }}"
                                    width="80"
                                    height="80"
                                    class="rounded-circle border object-fit-cover">

                            </div>

                            @endif

                            <!-- Status -->
                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Status
                                    <span class="text-danger">*</span>
                                </label>

                                <select class="form-select" name="status">

                                    <option value="active"
                                        {{ old('status', $intern->status) == 'active' ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="inactive"
                                        {{ old('status', $intern->status) == 'inactive' ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                        </div>

                        <!-- Divider -->
                        <hr class="my-4">

                        <!-- Buttons -->
                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-3">

                            <button type="submit"
                                class="btn btn-primary px-4">

                                <i class="bi bi-floppy me-2"></i>

                                Update Intern

                            </button>

                            <a href="{{ route('internsListing') }}"
                                class="btn btn-outline-secondary px-4">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <!-- Right Notes -->
        <div class="col-xl-3">

            <div class="card border-0 shadow-sm">

                <!-- Header -->
                <div class="card-header bg-white border-bottom py-3 px-4">

                    <div class="d-flex align-items-center gap-2">

                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center"
                            style="width:40px; height:40px;">

                            <i class="bi bi-info-lg"></i>

                        </div>

                        <h5 class="mb-0 fw-semibold">
                            Form Notes
                        </h5>

                    </div>

                </div>

                <!-- Notes -->
                <div class="card-body p-4">

                    <div class="d-flex align-items-start gap-3 mb-4">

                        <div class="text-primary">
                            <i class="bi bi-person-check fs-5"></i>
                        </div>

                        <div class="text-secondary small">
                            Only active interns can receive tasks.
                        </div>

                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">

                        <div class="text-success">
                            <i class="bi bi-clipboard-check fs-5"></i>
                        </div>

                        <div class="text-secondary small">
                            All required fields must be completed.
                        </div>

                    </div>

                    <div class="d-flex align-items-start gap-3">

                        <div class="text-warning">
                            <i class="bi bi-envelope fs-5"></i>
                        </div>

                        <div class="text-secondary small">
                            Email must be unique and not already in use.
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>