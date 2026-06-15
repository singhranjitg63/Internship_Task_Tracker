<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Intern Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="d-flex">

        <!-- Sidebar -->
        <div class="bg-dark text-white p-3 vh-100"
            style="width:280px; position:fixed;">

            <div class="d-flex align-items-center gap-3 mb-4">

                <div class="bg-primary text-white rounded p-2">
                    <i class="bi bi-calendar-check fs-4"></i>
                </div>

                <h5 class="mb-0">
                    Internship Task Tracker
                </h5>

            </div>

            <div class="nav flex-column gap-2">

               <a href="{{ route('dashboard') }}"
    class="btn btn-dark text-start">

    <i class="bi bi-house-fill me-2"></i>

    Dashboard
</a>
                @if(!auth()->user()->isIntern())
                <a href="{{ route('internsListing') }}"
                    class="btn btn-dark text-start">

                    <i class="bi bi-people-fill me-2"></i>

                    Interns

                </a>
                @endif

                @if(!auth()->user()->isIntern())
                <a href="{{ route('tasks.index') }}"
                    class="btn btn-dark text-start">

                    <i class="bi bi-list-check me-2"></i>

                    Tasks

                </a>
                @endif

                @if(!auth()->user()->isTeamLead())
                <a href="{{ route('tasks.myTasks') }}"
                    class="btn btn-dark text-start">

                    <i class="bi bi-list-check me-2"></i>

                    My Tasks

                </a>
                @endif

                @if(!auth()->user()->isTeamLead())
                <a href="{{ route('submissions.index') }}"
                    class="btn btn-dark text-start">

                    <i class="bi bi-file-earmark-text me-2"></i>

                    Submissions

                </a>
                @endif

                @if(!auth()->user()->isIntern())

                <a href="{{ route('reports.index') }}"
                    class="btn btn-dark text-start">

                    <i class="bi bi-graph-up me-2"></i>

                    Reports

                </a>

                @endif

                <a href=""
                    class="btn btn-dark text-start">

                    <i class="bi bi-chat-left me-2"></i>

                    Comments

                </a>

                <a href="{{ route('profile.index') }}"
                    class="btn btn-dark text-start">

                    <i class="bi bi-person-circle me-2"></i>

                    Profile

                </a>

                <hr class="border-secondary">

                <a href="{{ route('logout') }}"
                    class="btn btn-outline-light text-start">

                    <i class="bi bi-box-arrow-right me-2"></i>

                    Logout

                </a>

            </div>

        </div>

        <!-- Main Content -->
        <div class="flex-grow-1"
            style="margin-left:280px;">

            <!-- Topbar -->
            <div class="bg-white shadow-sm p-3 d-flex justify-content-between align-items-center">

                <div class="input-group"
                    style="max-width:350px;">

                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                        class="form-control"
                        placeholder="Search tasks...">

                </div>

                <div class="d-flex align-items-center gap-4">

                    <i class="bi bi-bell fs-4"></i>

                    <div class="d-flex align-items-center gap-2">

                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width:35px;height:35px;">

                            IU

                        </div>
                        <a href="{{ route('profile.index') }}">
                            <span class="fw-semibold">
                                Intern User
                            </span>
                        </a>

                    </div>

                    <a href="{{ route('logout') }}" class="btn btn-outline-dark">

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </a>

                </div>

            </div>

            <!-- Page Content -->
            <div class="container-fluid p-4">


                {{ $slot}}
            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    @if(session('success'))
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "timeOut": "2000",
        };
        toastr.success("{{session('success')}}");
    </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const approve = document.getElementById('approve');
            const reject = document.getElementById('reject');
            const box = document.getElementById('rejectionBox');

            approve.addEventListener('change', function() {
                box.classList.add('d-none');
            });

            reject.addEventListener('change', function() {
                box.classList.remove('d-none');
            });

        });
    </script>
</body>

</html>