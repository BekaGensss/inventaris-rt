<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('id')->paginate(12)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function directory(Request $request): View
    {
        $query = User::orderBy('id');
        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();
        return view('users.directory', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'role' => ['required', 'in:petugas_rt,admin_rt'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
            'permissions' => User::defaultPermissionsForRole($validated['role']),
        ]);

        return redirect()->route('users.index')->with('success', 'Akun baru berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:petugas_rt,admin_rt'],
            'password' => ['nullable', 'string', 'min:6', 'max:100'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($user->role !== $validated['role']) {
            $data['permissions'] = User::defaultPermissionsForRole($validated['role']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    public function toggleAccess(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'field' => ['required', 'in:is_active,can_export,can_delete,can_manage_masters,can_manage_users,role'],
            'value' => ['required'],
        ]);

        $field = $validated['field'];

        if ($user->id === Auth::id() && in_array($field, ['is_active', 'can_manage_users'], true) && ! filter_var($validated['value'], FILTER_VALIDATE_BOOLEAN)) {
            return response()->json([
                'ok' => false,
                'message' => 'Tidak dapat menonaktifkan akses akun Anda sendiri.',
            ], 422);
        }

        if ($field === 'is_active') {
            $user->update(['is_active' => filter_var($validated['value'], FILTER_VALIDATE_BOOLEAN)]);
        } elseif ($field === 'role') {
            $role = $validated['value'] === 'admin_rt' ? 'admin_rt' : 'petugas_rt';
            $user->update([
                'role' => $role,
                'permissions' => User::defaultPermissionsForRole($role),
            ]);
        } else {
            $perms = $user->permissions ?? User::defaultPermissionsForRole($user->role);
            $perms[$field] = filter_var($validated['value'], FILTER_VALIDATE_BOOLEAN);
            $user->update(['permissions' => $perms]);
        }

        return response()->json([
            'ok' => true,
            'role' => $user->role,
            'is_active' => $user->is_active,
            'permissions' => $user->permissions ?? User::defaultPermissionsForRole($user->role),
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Akun berhasil dihapus.');
    }
}
