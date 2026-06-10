<x-layout>
    <div class="container-fluid py-4">
        <!-- Page Title -->
        <div class="mb-4">
            <h2 class="fw-bold">Profile</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="">Dashboard</a>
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
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- User Info -->
                            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4 mb-4">
                                <div class="position-relative">
                                    <img src="{{ $user->profile && $user->profile->image
                    ? asset('uploads/interns/'.$user->profile->image)
                    : 'https://i.pravatar.cc/150?img=12' }}" class="rounded-circle border" width="120" height="120" alt="Profile">

                                    <input type="file" name="image" class="form-control mt-2">
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-3">
                                        {{ $user->name }}
                                    </h4>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-primary fs-6">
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
                                        ? \Carbon\Carbon::parse(
                                        $user->profile->joining_date
                                        )->format('d M Y'): 'N/A'}}
                                    </p>
                                </div>
                            </div>
                            <hr>

                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Name
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                                </div>
                                @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                                </div>
                                @error('email')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Phone
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', optional($user->profile)->phone) }}">
                                </div>
                                @error('phone')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                                @enderror
                            </div>
                            <div class="text-end">
                                <button type="submit"
                                    class="btn btn-primary">
                                    <i class="bi bi-floppy me-2"></i>
                                    Update Profile
                                </button>
                            </div>
                        </form>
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

                        <form action="{{ route('profile.password') }}" method="POST">

                            @csrf
                            @method('PUT')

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

                                    <input type="password" name="current_password" class="form-control" placeholder="Enter your current password">

                                </div>

                                @error('current_password')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                                @enderror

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

                                    <input type="password" name="new_password" class="form-control" placeholder="Enter your new password">

                                </div>

                                @error('password')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                                @enderror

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

                                    <input type="password" name="new_password_confirmation" class="form-control" placeholder="Confirm your new password">

                                </div>

                            </div>

                            <div class="text-end">

                                <button type="submit"
                                    class="btn btn-primary px-4">

                                    <i class="bi bi-shield-lock me-2"></i>

                                    Change Password

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
    </div>
</x-layout>