<x-layout>

    <div class="container-fluid py-4">

        <!-- Page Title -->
        <div class="mb-4">
            <h2 class="fw-bold">Profile</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="#">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Profile
                    </li>
                </ol>
            </nav>
        </div>

        <div class="row g-4">

            <!-- Profile Details -->
            <div class="col-lg-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body p-4">

                        <h3 class="fw-bold mb-2">
                            Profile Details
                        </h3>

                        <p class="text-muted mb-4">
                            Update your personal information and account details.
                        </p>

                        <!-- User Info -->
                        <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4 mb-4">

                            <div class="position-relative">

                                <img
                                    src="{{ $user->profile && $user->profile->image
        ? asset('uploads/interns/'.$user->profile->image)
        : 'https://i.pravatar.cc/150?img=12' }}"
                                    class="rounded-circle border"
                                    width="120"
                                    height="120"
                                    alt="Profile">

                                <button type="button"
                                    class="btn btn-light rounded-circle position-absolute bottom-0 end-0 border">
                                    <i class="bi bi-pencil"></i>
                                </button>

                            </div>

                            <div>

                                <h4 class="fw-bold mb-3">
                                    {{ $user->name }}
                                </h4>

                                <div class="d-flex flex-wrap gap-2 mb-3">

                                    <span class="badge bg-primary fs-6">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $user->role->role_name }}
                                    </span>

                                    <span class="badge bg-success fs-6">
                                        {{ ucfirst($user->status) }}
                                    </span>

                                </div>

                                <p class="text-muted mb-0">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    Joined on
                                    {{ optional($user->profile)->joining_date
    ? \Carbon\Carbon::parse($user->profile->joining_date)->format('d M Y')
    : 'N/A'
}}
                                </p>

                            </div>

                        </div>

                        <hr>

                        <!-- Name -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Name <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input type="text"
                                    class="form-control"
                                    value="{{ $user->name }}">

                            </div>

                            <small class="text-muted">
                                This is how your name will appear on the platform.
                            </small>

                        </div>

                        <!-- Email -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Email <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input type="email"
                                    class="form-control"
                                    value="{{ $user->email }}">

                            </div>
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Phone
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-telephone"></i>
                                    </span>

                                    <input type="text"
                                        class="form-control"
                                        value="{{ optional($user->profile)->phone }}"
                                        readonly>

                                </div>

                            </div>

                            <small class="text-muted">
                                We'll use this email for important notifications.
                            </small>

                        </div>

                        <div class="text-end">

                            <button class="btn btn-primary px-4">
                                <i class="bi bi-floppy me-2"></i>
                                Update Profile
                            </button>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Change Password -->
            <div class="col-lg-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body p-4">

                        <h3 class="fw-bold mb-2">
                            Change Password
                        </h3>

                        <p class="text-muted mb-4">
                            Ensure your account is using a long, random password.
                        </p>

                        <!-- Current Password -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Current Password
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password"
                                    class="form-control"
                                    placeholder="Enter your current password">

                                <span class="input-group-text">
                                    <i class="bi bi-eye"></i>
                                </span>

                            </div>

                            <small class="text-muted">
                                Enter your current account password.
                            </small>

                        </div>

                        <!-- New Password -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                New Password
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password"
                                    class="form-control"
                                    placeholder="Enter your new password">

                                <span class="input-group-text">
                                    <i class="bi bi-eye"></i>
                                </span>

                            </div>

                            <small class="text-muted">
                                Password must be at least 8 characters long.
                            </small>

                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Confirm Password
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password"
                                    class="form-control"
                                    placeholder="Confirm your new password">

                                <span class="input-group-text">
                                    <i class="bi bi-eye"></i>
                                </span>

                            </div>

                            <small class="text-muted">
                                Re-enter your new password to confirm.
                            </small>

                        </div>

                        <div class="text-center mt-5">

                            <button class="btn btn-primary px-5">
                                <i class="bi bi-shield-lock me-2"></i>
                                Change Password
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>