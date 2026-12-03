<?php

namespace App\Http\Controllers;

use App\Models\QcEvent;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $roleFilter = in_array($request->query('role'), ['admin', 'member'], true)
            ? $request->query('role')
            : null;
        $userQuery = User::query();
        if ($roleFilter !== null) {
            $userQuery->where('role', $roleFilter);
        }

        $users = $userQuery->latest()->paginate(15)->withQueryString();
        $memberCount = User::where('role', 'member')->count();
        $adminCount = User::where('role', 'admin')->count();
        $accountCount = $memberCount + $adminCount;
        $eventCount = QcEvent::count();

        return view('admin.dashboard', compact(
            'users',
            'memberCount',
            'adminCount',
            'accountCount',
            'eventCount',
            'roleFilter'
        ));
    }

    public function storeMember(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'member',
        ]);

        return redirect()->route('admin.dashboard', ['role' => 'member'])
            ->with('success', 'Akun anggota berhasil ditambahkan.');
    }

    public function resetMemberPassword(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'member', 404);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $user->forceFill(['password' => Hash::make($validated['password'])])->save();

        return redirect()->route('admin.dashboard', ['role' => 'member'])
            ->with('success', 'Password anggota berhasil direset.');
    }
}
