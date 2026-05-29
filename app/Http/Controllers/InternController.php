<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InternController extends Controller
{
    /**
     * Display intern listing.
     */
    public function index(Request $request)
    {
        $query = Intern::query();

        // Search
        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $request->search . '%');
            });
        }

        // Status Filter
        if ($request->status && $request->status != 'all') {

            $query->where('status', $request->status);
        }

        // Latest first
        $interns = $query->latest()->paginate(10);

        return view('internsListing', compact('interns'));
    }

    /**
     * Show add form.
     */
    public function create()
    {
        return view('addInterns');
    }

    /**
     * Store intern.
     */


public function store(Request $request)
{
    $request->validate([

        'name'          => 'required|string|max:255',

        'email'         => 'required|email|unique:users,email',

        'phone'         => 'required|string|max:20',

        'joining_date'  => 'required|date',

        'status'        => 'required|in:active,inactive',

        'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

    ]);

    /*
    |--------------------------------------------------------------------------
    | Upload Image
    |--------------------------------------------------------------------------
    */

    $imageName = null;

    if ($request->hasFile('image')) {

        $imageName = time() . '.' .
            $request->image->extension();

        $request->image->move(
            public_path('uploads/interns'),
            $imageName
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create User Account
    |--------------------------------------------------------------------------
    */

    $user = User::create([

        'name'      => $request->name,

        'email'     => $request->email,

        'password'  => Hash::make('password123'),

        'role'      => 'intern',

    ]);

    /*
    |--------------------------------------------------------------------------
    | Create Intern Profile
    |--------------------------------------------------------------------------
    */

    Intern::create([

        'user_id'       => $user->id,

        'name'          => $request->name,

        'email'         => $request->email,

        'phone'         => $request->phone,

        'joining_date'  => $request->joining_date,

        'status'        => $request->status,

        'image'         => $imageName,

    ]);

    return redirect()
        ->route('internsListing')
        ->with('success', 'Intern added successfully.');
}

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $intern = Intern::findOrFail($id);

        return view('editIntern', compact('intern'));
    }

    /**
     * Update intern.
     */
   public function update(Request $request, $id)
{
    $intern = Intern::findOrFail($id);

    $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|unique:interns,email,' . $intern->id,
        'phone'         => 'required|string|max:20',
        'joining_date'  => 'required|date',
        'status'        => 'required|in:active,inactive',
        'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imageName = $intern->image;

    if ($request->hasFile('image')) {

        $imageName = time() . '.' .
            $request->image->extension();

        $request->image->move(
            public_path('uploads/interns'),
            $imageName
        );
    }

    $intern->update([
        'name'          => $request->name,
        'email'         => $request->email,
        'phone'         => $request->phone,
        'joining_date'  => $request->joining_date,
        'status'        => $request->status,
        'image'         => $imageName,
    ]);

    return redirect()
        ->route('internsListing')
        ->with('success', 'Intern updated successfully.');
}

    /**
     * Delete intern.
     */
    public function destroy($id)
    {
        $intern = Intern::findOrFail($id);

        $intern->delete();

        return redirect()
            ->route('internsListing')
            ->with('success', 'Intern deleted successfully.');
    }
}