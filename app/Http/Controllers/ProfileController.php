<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // public function index()
    // {
    //     return view('profile.index');
    // }

    // public function update(Request $request)
    // {
    //     $request->validate([
    //         'name'  => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email,' . Auth::id(),
    //     ]);

    //     $user = Auth::user();

    //     $user->update([
    //         'name'  => $request->name,
    //         'email' => $request->email,
    //     ]);

    //     return back()->with('success', 'Profile updated successfully.');
    // }

    // public function updatePassword(Request $request)
    // {
    //     $request->validate([
    //         'current_password' => 'required',
    //         'password' => 'required|min:8|confirmed',
    //     ]);

    //     if (! Hash::check($request->current_password, Auth::user()->password)) {
    //         return back()->withErrors([
    //             'current_password' => 'Current password is incorrect.'
    //         ]);
    //     }

    //     Auth::user()->update([
    //         'password' => Hash::make($request->password),
    //     ]);

    //     return back()->with('success', 'Password changed successfully.');
    // }
}