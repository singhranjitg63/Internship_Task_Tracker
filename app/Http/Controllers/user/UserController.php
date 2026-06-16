<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;


class UserController extends Controller
{
    public function index(Request $request)
    {
    
        $query = User::with(['profile', 'role'])
            ->withCount('tasks');

        $query->whereHas('role', function ($q) {
            $q->where('role_name', 'Intern');
        });

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $interns = $query->orderBy('name', 'asc')->paginate(10);

        return view('interns.index', compact('interns'));
    }

    // Show add form.
   
    public function create()
    {
        return view('interns.create');
    }

    //Store intern.

    public function store(StoreUserRequest $request)
    {

        DB::transaction(function () use ($request) {

            $imageName = null;
              
            if ($request->hasFile('image')) {

                $imageName = time() . '.' .
                    $request->image->extension();
                $request->image->move(
                    public_path('uploads/interns'),
                    $imageName
                );
            }

            $internRole = Role::where('role_name', 'Intern')->first();

            $user = User::create([
                'role_id' => $internRole->id,
                'status' => $request->status,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            UserProfile::create([
                'user_id' => $user->id,
                'phone' => $request->phone,
                'joining_date' => $request->joining_date,
                'image' => $imageName,
            ]);
        });

        return redirect()->route('internsListing')->with('success', 'Intern created successfully.');
    }

    //Show edit form.
  
    public function edit($id)
    { 
        $intern = User::with('profile')->findOrFail($id);

        return view('interns.edit', compact('intern'));
    }

    //Update intern.

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::with('profile')->findOrFail($id);

        $imageName = optional($user->profile)->image;

        if ($request->hasFile('image')) {

            $imageName = time() . '.' .
                $request->image->extension();

            $request->image->move(
                public_path('uploads/interns'),
                $imageName
            );
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        $user->profile()->updateOrCreate(

            ['user_id' => $user->id],

            [
                'phone' => $request->phone,
                'joining_date' => $request->joining_date,
                'image' => $imageName,
            ]
        );

        return redirect()->route('internsListing')->with('success', 'Intern updated successfully.');
    }

    //Delete intern.
    
    public function destroy($id)
    {
        $intern = User::findOrFail($id);
        $intern->delete();
        return redirect()->route('internsListing')->with('success', 'Intern deleted successfully.');
    }

    // view  intern cards

    public function viewIntern($id)
    {
        $intern = User::with(['profile', 'tasks'])->findOrFail($id);
        $totalTasks = $intern->tasks->count();

        $pendingTasks = $intern->tasks->where('status', 'pending')->count();

        $inProgressTasks = $intern->tasks->where('status', 'in_progress')->count();

        $submittedTasks = $intern->tasks->where('status', 'submitted')->count();

        $approvedTasks = $intern->tasks->where('status', 'approved')->count();

        $rejectedTasks = $intern->tasks->where('status', 'rejected')->count();

        return view('interns.viewIntern',
            compact(
                'intern',
                'totalTasks',
                'pendingTasks',
                'inProgressTasks',
                'submittedTasks',
                'approvedTasks',
                'rejectedTasks'
            )
        );
    }

    // profile show

    public function profile()
    {
        $user = User::with([
            'profile',
            'role'
        ])->findOrFail(Auth::id());

        return view('profile.index', compact('user'));
    }

    // update profile

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = Auth::user();

        $imageName = optional($user->profile)->image;

        if ($request->hasFile('image')) {

            $imageName = time() . '.' .
                $request->image->extension();

            $request->image->move(
                public_path('uploads/interns'),
                $imageName
            );
        }

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $user->profile()->updateOrCreate(

            ['user_id' => $user->id],

            [
                'phone' => $request->phone,
                'image' => $imageName,
            ]
        );

        return back()->with('success', 'Profile updated successfully.');
    }

    // update password user

    public function changePassword(ChangePasswordRequest $request)
    {
        $user = Auth::user();

        if (!Hash::check(
            $request->current_password,
            $user->password
        )) {

            return back()->withErrors(['current_password' =>'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make(
                $request->new_password
            )
        ]);

        return back()->with('success','Password changed successfully.');
    }
}
