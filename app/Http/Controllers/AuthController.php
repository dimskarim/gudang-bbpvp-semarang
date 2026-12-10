<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\WarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('autentikasi.masuk');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginKey = strtolower(trim($credentials['username']));
        $remember = $request->boolean('remember');

        $user = User::query()
            ->where(function ($q) use ($loginKey) {
                $q->where('username', $loginKey)->orWhere('email', $loginKey);
            })
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Username/email atau password salah.']);
        }

        if ($user->status !== 'aktif') {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Akun Anda sedang nonaktif. Hubungi Super Admin.']);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $this->warehouse->log('Autentikasi', 'Login', 'Masuk ke sistem sebagai ' . $user->roleLabel());

        return redirect()->intended(route('dashboard'));
    }

    public function quickLogin(Request $request, string $role)
    {
        $normalizedRole = $role === 'panitia' ? 'pegawai' : $role;
        $usernameMap = [
            'super_admin' => 'kabag.umum',
            'admin_gudang' => 'admin.gudang',
            'pegawai' => 'pemohon.lsp',
        ];

        if (!isset($usernameMap[$normalizedRole])) {
            return redirect()->route('login')->withErrors(['username' => 'Role login cepat tidak dikenali.']);
        }

        $username = $usernameMap[$normalizedRole];
        $user = User::where('username', $username)->where('status', 'aktif')->first()
            ?? User::where('role', $normalizedRole)->where('status', 'aktif')->first();

        if (!$user) {
            return redirect()->route('login')->withErrors(['username' => 'Akun aktif untuk role tersebut belum tersedia.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $this->warehouse->log('Autentikasi', 'Login', 'Masuk melalui akses cepat (' . $user->roleLabel() . ')');

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            $this->warehouse->log('Autentikasi', 'Logout', 'Keluar dari sistem');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showChangePassword()
    {
        return view('autentikasi.ubah-password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        $user = $request->user();
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        $this->warehouse->log('Autentikasi', 'Ubah Password', 'Memperbarui password akun ' . $user->username);

        return redirect()->route('password.change')->with('success', 'Password berhasil diperbarui.');
    }
}
