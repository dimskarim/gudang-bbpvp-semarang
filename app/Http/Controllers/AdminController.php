<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\RolePermission;
use App\Models\User;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    public function users(Request $request)
    {
        $tab = $request->query('tab', 'pengguna');
        $users = User::orderBy('id')->get();
        $permissions = RolePermission::orderBy('id')->get();

        return view('super-admin.pengguna.daftar', compact('tab', 'users', 'permissions'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:super_admin,admin_gudang,pegawai,panitia'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'username' => strtolower(trim($data['username'])),
            'name' => $data['name'],
            'email' => strtolower(trim($data['username'])) . '@bbpvp-semarang.id',
            'role' => $data['role'] === 'panitia' ? 'pegawai' : $data['role'],
            'status' => 'aktif',
            'password' => Hash::make($data['password']),
        ]);

        $this->warehouse->log('Akun & Hak Akses', 'Tambah Akun', 'Membuat akun baru ' . $user->username . ' (' . $user->roleLabel() . ')');

        return back()->with('success', 'Akun ' . $user->username . ' berhasil dibuat.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:60', 'unique:users,username,' . $user->id],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:super_admin,admin_gudang,pegawai,panitia'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $user->update([
            'username' => strtolower(trim($data['username'])),
            'name' => $data['name'],
            'role' => $data['role'] === 'panitia' ? 'pegawai' : $data['role'],
            'status' => $data['status'],
        ]);

        $this->warehouse->log('Akun & Hak Akses', 'Ubah Akun', 'Memperbarui akun ' . $user->username);

        return back()->with('success', 'Akun ' . $user->username . ' berhasil diperbarui.');
    }

    public function resetPassword(User $user)
    {
        $user->update(['password' => Hash::make('password')]);
        $this->warehouse->log('Akun & Hak Akses', 'Reset Password', 'Mereset password akun ' . $user->username . ' ke default (password)');

        return back()->with('success', 'Password akun ' . $user->username . ' berhasil direset menjadi "password".');
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($request->user()?->id === $user->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan login.']);
        }

        $username = $user->username;
        $user->delete();
        $this->warehouse->log('Akun & Hak Akses', 'Hapus Akun', 'Menghapus akun pengguna ' . $username);

        return back()->with('success', 'Akun ' . $username . ' berhasil dihapus.');
    }

    public function savePermissions(Request $request)
    {
        $matrix = $request->input('permissions', []);
        foreach (RolePermission::all() as $perm) {
            $row = $matrix[$perm->id] ?? [];
            $perm->update([
                'super_admin' => $perm->module_key === 'admin' ? true : isset($row['super_admin']),
                'admin_gudang' => isset($row['admin_gudang']),
                'panitia' => isset($row['panitia']),
            ]);
        }

        RolePermission::clearCache();

        $this->warehouse->log('Akun & Hak Akses', 'Simpan Hak Akses', 'Memperbarui matriks hak akses role pengguna');

        return redirect()->route('admin.users', ['tab' => 'role'])->with('success', 'Pengaturan hak akses berhasil disimpan.');
    }

    public function auditLogs()
    {
        $logs = AuditLog::latest('id')->get();

        return view('super-admin.riwayat-aktivitas.daftar', compact('logs'));
    }
}
