<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\AuthAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Pesan sengaja umum agar tidak membocorkan apakah username terdaftar.
    private const FAILED_MESSAGE = 'Username atau password salah.';

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $account = AuthAccount::findActiveByUsername($request->validated('username'));

        if (! $account?->canLogin($request->validated('password'))) {
            return back()->withErrors(['username' => self::FAILED_MESSAGE])->onlyInput('username');
        }

        Auth::login($account);
        // ID sesi baru setelah login mencegah session fixation.
        $request->session()->regenerate();

        return redirect()->intended(route('pegawai.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
