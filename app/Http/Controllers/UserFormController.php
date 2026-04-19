<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = User::with(['profile', 'roles', 'subjects'])->get();
        return view('admin.pages.view-users', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $roles = Role::all();
        $subjects = Subject::all();

        return view('admin.pages.add-user', compact('roles', 'subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|confirmed|min:6',
            'pfimage' => 'nullable|image|max:2048',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:Male,Female,Other',
            'department' => 'required|string',
            'subject' => 'nullable|array',
            'subject.*' => 'exists:subjects,id',
            'role' => 'nullable|array',
            'role.*' => 'exists:roles,id',
            'bio' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        if ($request->hasFile('pfimage')) {
            $filename = $request->file('pfimage')->store('profile_images', 'public');
        }

        $user->profile()->create([
            'pfimage' => $filename ?? null,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'department' => $request->department,
            'bio' => $request->bio,
            'status' => $request->has('status') ? true : false,
        ]);

        $user->roles()->attach($request->role);
        $user->subjects()->attach($request->subject);

        return back()->with('success', 'User registered successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
        $roles = Role::all();
        $subjects = Subject::all();

        return view('admin.pages.add-user', compact('user', 'roles', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|confirmed|min:6',
            'pfimage' => 'nullable|image|max:2048',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:Male,Female,Other',
            'department' => 'required|string',
            'subject' => 'nullable|array',
            'subject.*' => 'exists:subjects,id',
            'role' => 'nullable|array',
            'role.*' => 'exists:roles,id',
            'bio' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        // Update user fields
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->filled('password') ? bcrypt($request->password) : $user->password,
        ]);

        // Handle profile image if uploaded
        if ($request->hasFile('pfimage')) {
            if ($user->profile?->pfimage && Storage::disk('public')->exists($user->profile->pfimage)) {
                Storage::disk('public')->delete($user->profile->pfimage);
            }
            $filename = $request->file('pfimage')->store('profile_images', 'public');
        }

        // Update or create profile
        $user->profile()->updateOrCreate([], [
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'department' => $request->department,
            'bio' => $request->bio,
            'status' => $request->has('status'),
            'pfimage' => $filename ?? $user->profile->pfimage ?? null,
        ]);

        // Sync roles and subjects
        $user->roles()->sync($request->role ?? []);
        $user->subjects()->sync($request->subject ?? []);

        return back()->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Delete profile image if exists
        if ($user->profile?->pfimage && Storage::disk('public')->exists($user->profile->pfimage)) {
            Storage::disk('public')->delete($user->profile->pfimage);
        }

        // Detach relationships
        $user->roles()->detach();
        $user->subjects()->detach();

        // Delete profile
        $user->profile()?->delete();

        // Delete the user
        $user->delete();

        return back()->with('success', 'User deleted successfully!');
    }
}
