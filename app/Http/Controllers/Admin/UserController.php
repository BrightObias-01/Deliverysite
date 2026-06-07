<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $admins = User::latest()->get();
        return view(
            'admins.index',
            compact('admins')
        );
    }
    public function create()
    {
        return view('admins.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect()
            ->route('admins.index')
            ->with('success', 'Admin added successfully.');
    }
    public function destroy(User $user)
    {
        if (auth()->id() == $user->id) {
            return back()->with(
                'error',
                'You cannot delete yourself.'
            );
        }
        $user->delete();
        return back()->with(
            'success',
            'Admin removed.'
        );
    }
}