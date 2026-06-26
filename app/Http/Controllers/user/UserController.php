<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Repositories\user\UserRepository;


class UserController extends Controller
{
    protected $userRepository;

    public function __construct(
        UserRepository $userRepository
    ) {
        $this->userRepository = $userRepository;
    }

    //show listing data intern
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $interns = $this->userRepository->getInterns($request);
        return view('interns.index', compact('interns'));
    }

    //show create intern form
    public function create()
    {
        $this->authorize('create', User::class);

        return view('interns.create');
    }

    //Store intern.
    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', User::class);

        $this->userRepository->createIntern($request);
        return redirect()->route('internsListing')->with('success', 'Intern created successfully.');
    }

    //Show edit form.
    public function edit($id)
    {
        $intern = User::findOrFail($id);

        $this->authorize('update', $intern);
        $intern = $this->userRepository->getInternById($id);

        return view('interns.edit', compact('intern'));
    }

    //Update intern.
    public function update(UpdateUserRequest $request, $id)
    {
        $intern = User::findOrFail($id);
        $this->authorize('update', $intern);

        $this->userRepository->updateIntern($request, $id);
        return redirect()->route('internsListing')->with('success', 'Intern updated successfully.');
    }

    //Delete intern.
    public function destroy($id)
    {
        $this->userRepository->deleteIntern($id);
        return redirect()->route('internsListing')->with('success', 'Intern deleted successfully.');
    }

    // view  intern cards
    public function viewIntern($id)
    {
        $intern = $this->userRepository->getInternDetails($id);

        return view(
            'interns.viewIntern',
            [
                'intern' => $intern,
                'totalTasks' => $intern->tasks->count(),
                'pendingTasks' => $intern->tasks->where('status', 'pending')->count(),
                'inProgressTasks' => $intern->tasks->where('status', 'in_progress')->count(),
                'submittedTasks' => $intern->tasks->where('status', 'submitted')->count(),
                'approvedTasks' => $intern->tasks->where('status', 'approved')->count(),
                'rejectedTasks' => $intern->tasks->where('status', 'rejected')->count(),
            ]
        );
    }

    // profile show
    public function profile()
    {
        $user = $this->userRepository->getProfile();
        return view('profile.index', compact('user'));
    }

    // update profile
    public function updateProfile(UpdateProfileRequest $request)
    {
        $this->userRepository->updateProfile($request);
        return back()->with('success', 'Profile updated successfully.');
    }

    // update password user
    public function changePassword(ChangePasswordRequest $request)
    {
        $this->userRepository->changePassword($request);
        return back()->with('success', 'Password changed successfully.');
    }
}
