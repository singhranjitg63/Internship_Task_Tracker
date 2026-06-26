<?php

namespace App\Repositories\User;

use App\Models\User;
use App\Models\Role;
use App\Models\UserProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    //listing of interns index
    public function getInterns($request)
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

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        return $query->orderBy('name')->paginate(10);
    }

    //create new intern 
    public function createIntern($request)
    {
        try {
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
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    //select edit id intern
    public function getInternById($id)
    {
        return User::with('profile')->findOrFail($id);
    }

    //update intern 
    public function updateIntern($request, $id)
    {
        try {

            DB::transaction(function () use ($request, $id) {
                $user = User::with('profile')->findOrFail($id);

                $imageName = optional($user->profile)->image;

                if ($request->hasFile('image')) {

                    $imageName = time() . '.' .
                        $request->image->extension();

                    $request->image->move(public_path('uploads/interns'), $imageName);
                }

                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'status' => $request->status,
                ]);

                $user->profile()->updateOrCreate(

                    ['user_id' => $user->id],
                    ['phone' => $request->phone, 'joining_date' => $request->joining_date, 'image' => $imageName,]
                );
            });
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    //delete data in intern listing
    public function deleteIntern($id)
    {
        try {
            $intern = User::findOrFail($id);
            $intern->delete();
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    //open view page in intern details
    public function getInternDetails($id)
    {
        return User::with(['profile', 'tasks'])->findOrFail($id);
    }

    //open profile page 
    public function getProfile()
    {
        return User::with(['profile', 'role'])->findOrFail(Auth::id());
    }

    //update profile of user 
    public function updateProfile($request)
    {
        try {
            DB::transaction(function () use ($request) {
                $user = Auth::user();
                $imageName = optional($user->profile)->image;

                if ($request->hasFile('image')) {

                    $imageName = time() . '.' . $request->image->extension();

                    $request->image->move(public_path('uploads/interns'), $imageName);
                }

                $user->update([
                    'name'  => $request->name,
                    'email' => $request->email,
                ]);

                $user->profile()->updateOrCreate(

                    ['user_id' => $user->id],
                    ['phone' => $request->phone, 'image' => $imageName,]
                );
            });
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    //changepassword user profile login
    public function changePassword($request)
    {
        try {
            $user = Auth::user();
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $user->update(['password' => Hash::make($request->new_password)]);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
}
