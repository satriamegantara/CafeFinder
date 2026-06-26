<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->withCount('reviews')->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount('reviews');
        $reviews = $user->reviews()->with('cafe')->latest()->paginate(7);
        return view('admin.users.show', compact('user', 'reviews'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,member',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Role user berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        // Admin tidak bisa menghapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        // Admin terakhir tidak bisa dihapus
        if ($user->role === 'admin') {
            $activeAdminCount = User::where('role', 'admin')->where('id', '!=', $user->id)->count();
            if ($activeAdminCount <= 0) {
                return redirect()->route('admin.users.index')->with('error', 'Tidak dapat menghapus admin terakhir!');
            }
        }

        ActivityLog::record(
            'delete_user',
            auth()->id(),
            User::class,
            $user->id,
            ['name' => $user->name, 'email' => $user->email]
        );

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }
}