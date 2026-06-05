<x-layout>

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h1 class="fw-bold mb-1">Interns</h1>
            <p class="text-secondary mb-0">
                Manage intern accounts and track their status
            </p>
        </div>

        <a href="{{ route('addInterns') }}" class="btn btn-primary px-4 py-2">
            <i class="bi bi-plus-lg me-1"></i>
            Add Intern
        </a>

    </div>
    

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <form method="GET" action="{{ route('internsListing') }}">

                <div class="row g-4 align-items-end">

                    <div class="col-lg-5">

                        <label class="form-label fw-semibold">
                            Search
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Search by name, email, or phone">

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <label class="form-label fw-semibold">
                            Status
                        </label>

                        <select class="form-select" name="status">

                            <option value="all">
                                All Statuses
                            </option>

                            <option value="active"
                                {{ request('status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <div class="col-lg-3 d-flex gap-2">

                        <button class="btn btn-primary w-100">
                            Filter
                        </button>

                        <a href="{{ route('internsListing') }}"
                            class="btn btn-light border w-100">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Alert -->
    <div class="alert alert-info d-flex align-items-center gap-2 shadow-sm mb-4">

        <i class="bi bi-info-circle-fill"></i>

        <span>
            Team Leads can add, edit, view, activate, or deactivate interns.
        </span>

    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="py-3">Name</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Phone</th>
                            <th class="py-3">Joining Date</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Tasks Count</th>
                            <th class="py-3 text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($interns as $intern)

                        <tr>

                            <td class="px-4">
                                {{ $loop->iteration }}
                            </td>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    @if($intern->profile && $intern->profile->image)

                                    <img src="{{ asset('uploads/interns/'.$intern->profile->image) }}"
                                        class="rounded-circle"
                                        width="45"
                                        height="45">

                                    @else

                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($intern->name) }}"
                                        class="rounded-circle"
                                        width="45"
                                        height="45">

                                    @endif

                                    <span class="fw-semibold">
                                        {{ $intern->name }}
                                    </span>

                                </div>

                            </td>

                            <td>{{ $intern->email }}</td>

                            <td>{{ $intern->profile->phone ?? '-' }}</td>

                            <td>
                                {{ optional($intern->profile)->joining_date
    ? \Carbon\Carbon::parse($intern->profile->joining_date)->format('M d, Y')
    : '-'
}}
                            </td>

                            <td>

                                @if($intern->status == 'active')

                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    Active
                                </span>

                                @else

                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                                    Inactive
                                </span>

                                @endif

                            </td>

                            <td>
                                0
                            </td>

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('interns.view', $intern->id) }}"
                                        class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('interns.edit', $intern->id) }}"
                                        class="btn btn-sm btn-outline-warning">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <form action="{{ route('interns.delete', $intern->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this intern?')">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8" class="text-center py-5">

                                No interns found.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Footer -->
        <div class="card-footer bg-white border-top">

            <div class="d-flex justify-content-end p-3">

                {{ $interns->links() }}

            </div>

        </div>

    </div>

    <!-- Footer -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4 text-secondary small">

        <div>
            © 2025 Internship Task Tracker. All rights reserved.
        </div>

        <div class="d-flex gap-3">
            <span>Privacy Policy</span>
            <span>Terms of Service</span>
            <span>Help & Support</span>
        </div>

    </div>

</x-layout>