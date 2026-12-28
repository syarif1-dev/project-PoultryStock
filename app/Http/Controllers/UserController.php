<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RiwayatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $items = User::orderByRaw("CASE WHEN role = 'owner' THEN 0 ELSE 1 END")
            ->orderBy('nama')
            ->paginate(10);

        return view('users.index', compact('items'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'produksi'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['nama'],
            'nama' => $data['nama'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        $this->log("Admin menambahkan akun {$user->nama} ({$user->role}).");

        return redirect()->route('users.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        if ($user->role === 'owner') {
            return redirect()->route('users.index')
                ->with('error', 'Akun Owner dilindungi dan tidak dapat diubah.');
        }

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Admin tidak dapat mengubah akun yang sedang digunakan.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role === 'owner' || $user->id === auth()->id()) {
            abort(403, 'Akun ini tidak dapat diubah melalui Manajemen Akun.');
        }

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required', 'string', 'max:50', 'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id)
            ],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'role' => ['required', Rule::in(['admin', 'produksi'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->nama = $data['nama'];
        $user->name = $data['nama'];
        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        $this->log("Admin memperbarui akun {$user->nama}.");

        return redirect()->route('users.index')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->role === 'owner' || $user->id === auth()->id()) {
            abort(403, 'Akun ini tidak dapat dinonaktifkan.');
        }

        if ($user->role === 'admin' && $user->is_active) {
            $activeAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($activeAdmins <= 1) {
                return redirect()->route('users.index')
                    ->with('error', 'Minimal harus ada satu akun Admin yang aktif.');
            }
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'mengaktifkan' : 'menonaktifkan';

        $this->log("Admin {$status} akun {$user->nama}.");

        return redirect()->route('users.index')
            ->with('success', 'Status akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'owner' || $user->id === auth()->id()) {
            abort(403, 'Akun ini tidak dapat dihapus.');
        }

        if ($user->role === 'admin' && $user->is_active) {
            $activeAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($activeAdmins <= 1) {
                return redirect()->route('users.index')
                    ->with('error', 'Minimal harus ada satu akun Admin yang aktif.');
            }
        }

        $nama = $user->nama;
        $user->delete();

        $this->log("Admin menghapus akun {$nama}.");

        return redirect()->route('users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    private function log(string $activity): void
    {
        RiwayatAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => $activity,
            'tanggal_aktivitas' => now(),
        ]);
    }
}
