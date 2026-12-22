<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalAdmins = User::count();

        $securityChecks = [
            ['label' => 'Semua Route /admin Terproteksi Login & Sesi', 'ok' => true],
            ['label' => 'Registrasi Publik (/register) Dinonaktifkan', 'ok' => true],
            ['label' => 'Rate Limit Anti Brute-Force Login', 'ok' => true],
            ['label' => 'Proteksi CSRF & Header Keamanan (HSTS, XFO, nosniff)', 'ok' => true],
            ['label' => 'Enkripsi Sesi (SESSION_ENCRYPT=true)', 'ok' => (bool) config('session.encrypt')],
            ['label' => 'Cookie Aman HTTPS (SESSION_SECURE_COOKIE=true)', 'ok' => (bool) config('session.secure')],
            ['label' => 'Mode Debug Nonaktif (APP_DEBUG=false)', 'ok' => !config('app.debug')],
            ['label' => 'Koneksi HTTPS / Production', 'ok' => request()->isSecure() || app()->environment('production')],
        ];

        return view('admin.account.index', compact('user', 'totalAdmins', 'securityChecks'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $emailChanged = strtolower((string) $request->input('email')) !== strtolower((string) $user->email);

        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ];

        if ($emailChanged) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validate($rules, [
            'current_password.required' => 'Masukkan password saat ini untuk mengganti email.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return back()->with('success', 'Profil akun (nama & email) berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Putuskan sesi perangkat lain & perbarui sesi aktif
        Auth::logoutOtherDevices($validated['password']);
        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diganti dan sesi perangkat lain telah dikeluarkan.');
    }
}
