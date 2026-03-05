<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        $usersByRole = User::selectRaw('role, COUNT(*) as count')->groupBy('role')->pluck('count', 'role');
        $destinations = Destination::all();

        return view('dashboard.superadmin', compact('users', 'usersByRole', 'destinations'));
    }

    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:super_admin,admin,vendor,tour_guide,wisatawan',
        ]);

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:super_admin,admin,vendor,tour_guide,wisatawan',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function manageDestination(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'tour_guide_fee' => 'nullable|numeric|min:0',
            'operating_hours' => 'nullable|string',
        ]);

        Destination::create([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'category' => $request->category,
            'price' => $request->price,
            'quota' => $request->quota,
            'tour_guide_fee' => $request->tour_guide_fee ?? 0,
            'operating_hours' => $request->operating_hours ?? '08:00 - 17:00',
            'image' => $request->image,
        ]);

        return back()->with('success', 'Destinasi baru berhasil ditambahkan.');
    }

    public function deleteDestination(Destination $destination)
    {
        $destination->delete();
        return back()->with('success', 'Destinasi berhasil dihapus.');
    }
}
