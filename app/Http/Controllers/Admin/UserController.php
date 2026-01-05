<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Helper function untuk memeriksa hak akses Super Admin.
     */
    private function checkSuperAdmin()
    {
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki hak akses untuk tindakan ini.');
        }
    }

    public function index()
    {
        $this->checkSuperAdmin();
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $this->checkSuperAdmin();
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users|ends_with:@kembanglangit.com',
            'role' => ['required', Rule::in(['admin', 'superadmin'])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.ends_with' => 'Alamat email harus menggunakan domain @kembanglangit.com',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->checkSuperAdmin();

        if ($user->role === 'superadmin' && $user->id !== Auth::id()) {
            return redirect()->route('admin.users.index')->with('error', 'Akun Super Admin lain tidak dapat diedit.');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->checkSuperAdmin();

        if ($user->role === 'superadmin' && $user->id !== Auth::id()) {
            return redirect()->route('admin.users.index')->with('error', 'Akun Super Admin lain tidak dapat diubah.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id), 'ends_with:@kembanglangit.com'],
            'role' => ['required', Rule::in(['admin', 'superadmin'])],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'email.ends_with' => 'Alamat email harus menggunakan domain @kembanglangit.com',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->checkSuperAdmin();

        if ($user->role === 'superadmin') {
            return redirect()->route('admin.users.index')->with('error', 'Akun Super Admin tidak dapat dihapus.');
        }

        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
