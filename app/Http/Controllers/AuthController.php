<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->remember)) {
            $request->session()->regenerate();

            $user = auth()->user();

            // Cek apakah user sudah verifikasi OTP
            if (!$user->is_verified) {
                // Generate OTP baru dan kirim
                $this->generateAndSendOtp($user);
                return redirect()->route('verify.otp');
            }

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'is_verified' => false,
        ]);

        Auth::login($user);

        // Generate dan kirim OTP
        $this->generateAndSendOtp($user);

        return redirect()->route('verify.otp')->with('success', 'Kode OTP telah dikirim ke email Anda!');
    }

    public function showVerifyOtp()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->is_verified) {
            return redirect()->route('home');
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|string|size:6',
        ]);

        $user = auth()->user();

        if (!$user->otp_code) {
            return back()->withErrors(['otp_code' => 'Kode OTP tidak ditemukan. Silakan kirim ulang.']);
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp_code' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang.']);
        }

        if ($request->otp_code !== $user->otp_code) {
            return back()->withErrors(['otp_code' => 'Kode OTP salah. Silakan coba lagi.']);
        }

        // Verifikasi berhasil
        $user->update([
            'is_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        return redirect()->route('home')->with('success', 'Akun Anda berhasil diverifikasi! Selamat datang di BetafishIT.');
    }

    public function resendOtp()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->is_verified) {
            return redirect()->route('home');
        }

        $this->generateAndSendOtp($user);

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    /**
     * Generate 6-digit OTP dan kirim via email
     */
    private function generateAndSendOtp(User $user)
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        Mail::to($user->email)->queue(new OtpMail($otp, $user->name));
    }
}
