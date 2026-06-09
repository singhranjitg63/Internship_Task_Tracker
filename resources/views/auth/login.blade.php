<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Task Tracker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <div class="container py-3">

        <!-- Logo & Heading -->
        <div class="text-center mb-3">

            <i class="bi bi-clipboard-check text-primary fs-1"></i>

            <h2 class="fw-bold mb-1">
                Internship Task Tracker
            </h2>

            <p class="text-muted">
                Sign in to your account to continue
            </p>

        </div>

        <!-- Login Card -->
        <div class="card shadow-lg border-0">

            <div class="row g-0">

                <!-- Left Side -->
                <div class="col-lg-6">

                    <div class="card-body text-center p-3">

                        <!-- <img src="https://via.placeholder.com/500x300"
                            class="img-fluid mb-2"
     style="max-height:250px;"> -->

                        <h2 class="fw-bold">
                            Track. Collaborate. Succeed.
                        </h2>

                        <p class="text-muted">
                            Stay organized, manage tasks efficiently,
                            and achieve your goals together as a team.
                        </p>

                        <div class="row mt-2">

                            <div class="col-md-6 mb-3">

                                <div class="card h-100 ">

                                    <div class="card-body py-2">

                                        <i class="bi bi-person-workspace text-primary fs-3"></i>

                                        <h5 class="mt-2">
                                            Team Lead
                                        </h5>

                                        <p class="text-muted small">
                                            Assign tasks and track progress
                                        </p>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <div class="card h-100">

                                    <div class="card-body">

                                        <i class="bi bi-person text-success fs-1"></i>

                                        <h5 class="mt-2">
                                            Intern
                                        </h5>

                                        <p class="text-muted small">
                                            Update tasks and deliver results
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Right Side -->
                <div class="col-lg-6">

                    <div class="card-body p-4">

                        <h3 class="fw-bold mb-1">
                            Welcome Back!
                        </h3>

                        <p class="text-muted mb-4">
                            Please login to your account
                        </p>

                        <form action="{{ route('login.submit') }}" method="POST">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Email Address
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <input type="email"
                                        class="form-control"
                                        name="email"
                                        placeholder="Enter your email address">

                                </div>
                                @error('email')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Password
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input type="password"
                                        class="form-control"
                                        name="password"
                                        placeholder="Enter your password">

                                    <span class="input-group-text">
                                        <i class="bi bi-eye"></i>
                                    </span>

                                </div>
                                @error('password')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div class="form-check">

                                    <input class="form-check-input"
                                        type="checkbox"
                                        id="remember">

                                    <label class="form-check-label"
                                        for="remember">

                                        Remember Me

                                    </label>

                                </div>

                                <a href="#" class="text-decoration-none">
                                    Forgot Password?
                                </a>

                            </div>

                            <button type="submit"
                                class="btn btn-primary w-100">

                                Login

                            </button>

                        </form>

                        <!-- <div class="alert alert-danger mt-4 mb-0">

                        Invalid email or password.
                        Please try again.

                    </div> -->

                    </div>

                </div>

            </div>

        </div>

        <!-- Footer -->
        <div class="text-center mt-2 text-muted small">

            © 2024 Internship Task Tracker.
            All rights reserved.

        </div>

    </div>

</body>

</html>