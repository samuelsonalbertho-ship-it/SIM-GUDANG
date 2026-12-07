<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $allowedSorts = ['name', 'email', 'role', 'status', 'last_login_at', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $users = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('pengguna.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['Admin', 'Staf', 'Manager'])],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
            'no_hp' => $validated['no_hp'] ?? null,
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        AuditLogService::log('Create', 'Manajemen Pengguna', "Menambahkan pengguna baru {$user->name} ({$user->role}).", $user->id, null, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'status' => $user->status,
        ]);

        return back()->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'role' => ['required', Rule::in(['Admin', 'Staf', 'Manager'])],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        // Cegah menonaktifkan atau menurunkan role satu-satunya Admin aktif
        if ($pengguna->role === 'Admin' && $pengguna->status === 'Aktif') {
            $otherActiveAdmins = User::where('role', 'Admin')
                ->where('status', 'Aktif')
                ->where('id', '!=', $pengguna->id)
                ->count();

            if ($otherActiveAdmins === 0 && ($validated['role'] !== 'Admin' || $validated['status'] !== 'Aktif')) {
                return back()->with('error', 'Tidak dapat mengubah role atau menonaktifkan satu-satunya Admin aktif.');
            }
        }

        $oldData = [
            'name' => $pengguna->name,
            'email' => $pengguna->email,
            'role' => $pengguna->role,
            'status' => $pengguna->status,
            'no_hp' => $pengguna->no_hp,
        ];

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $pengguna->update($updateData);

        AuditLogService::log('Update', 'Manajemen Pengguna', "Memperbarui data pengguna {$pengguna->name}.", $pengguna->id, $oldData, [
            'name' => $pengguna->name,
            'email' => $pengguna->email,
            'role' => $pengguna->role,
            'status' => $pengguna->status,
            'no_hp' => $pengguna->no_hp,
        ]);

        return back()->with('success', "Data pengguna {$pengguna->name} berhasil diperbarui.");
    }

    public function destroy(User $pengguna): RedirectResponse
    {
        if (auth()->id() === $pengguna->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($pengguna->role === 'Admin' && $pengguna->status === 'Aktif') {
            $otherActiveAdmins = User::where('role', 'Admin')
                ->where('status', 'Aktif')
                ->where('id', '!=', $pengguna->id)
                ->count();

            if ($otherActiveAdmins === 0) {
                return back()->with('error', 'Tidak dapat menghapus satu-satunya Admin aktif dalam sistem.');
            }
        }

        $oldData = $pengguna->only(['name', 'email', 'role', 'status']);
        $name = $pengguna->name;
        $id = $pengguna->id;

        try {
            $pengguna->delete();
        } catch (\Throwable) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat transaksi terkait.');
        }

        AuditLogService::log('Delete', 'Manajemen Pengguna', "Menghapus pengguna {$name}.", $id, $oldData, null);

        return back()->with('success', "Pengguna {$name} berhasil dihapus.");
    }
}
