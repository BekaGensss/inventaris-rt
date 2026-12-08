<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request, SecureUploadService $upload): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6', 'max:100', 'confirmed'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            $newPath = $upload->storeSafeImage($request->file('avatar'), 'avatars');
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = $newPath;
        }

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profil dan foto berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.required' => 'Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun.',
            'current_password.current_password' => 'Kata sandi konfirmasi tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($user->isAdmin() && User::where('role', 'admin_rt')->where('is_active', true)->count() <= 1) {
            return back()->withErrors([
                'current_password' => 'Tidak dapat menghapus satu-satunya akun Admin RT yang aktif.',
            ]);
        }

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('login')->with('success', 'Akun Anda telah dihapus.');
    }
}
