<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Tampilkan halaman login untuk panitia, dewan juri, dan peserta lomba.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::guard('participant')->check()) {
            return redirect()->route('participant.dashboard');
        }

        if (Auth::check()) {
            return Auth::user()->isJudge()
                ? redirect()->route('judge.dashboard')
                : redirect()->route('admin.dashboard');
        }

        $activeTab = $request->query('tab', session('active_tab', 'admin'));

        return view('admin.login', [
            'activeTab' => $activeTab,
        ]);
    }

    /**
     * Memproses otentikasi login admin dan dewan juri (bisa menggunakan Email atau Username).
     */
    public function login(Request $request): RedirectResponse
    {
        // Mendukung input dari form dengan nama 'login' atau 'email'
        $loginInput = trim((string) ($request->input('login') ?: $request->input('email')));

        $request->merge(['login_identifier' => $loginInput]);

        $request->validate([
            'login_identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login_identifier.required' => 'Email atau Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $fieldType => $loginInput,
            'password' => $request->input('password'),
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            session()->forget('url.intended');

            /** @var User $user */
            $user = Auth::user();

            if ($user->isJudge()) {
                return redirect()->route('judge.dashboard')
                    ->with('status', "Selamat datang, {$user->name}! Silakan lakukan penilaian karya Top 10.");
            }

            return redirect()->route('admin.dashboard')
                ->with('status', 'Selamat datang kembali di Dashboard Panitia BTIKP!');
        }

        return redirect()->route('admin.login', ['tab' => 'admin'])
            ->withInput($request->only('email', 'login', 'remember'))
            ->withErrors([
                'email' => 'Kombinasi akun (email/username) dan kata sandi yang Anda masukkan tidak sesuai.',
            ]);
    }

    /**
     * Memproses otentikasi login peserta (Email pendaftaran + Password nomor WhatsApp).
     */
    public function loginParticipant(Request $request): RedirectResponse
    {
        $email = strtolower(trim((string) $request->input('email')));
        $rawWa = (string) $request->input('whatsapp_number');
        $throttleKey = 'participant-login:' . Str::transliterate($email . '|' . $request->ip());

        // Rate limiting: batasi 5 percobaan gagal per 60 detik
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->route('admin.login', ['tab' => 'participant'])
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'participant' => "Terlalu banyak percobaan login yang gagal. Silakan coba lagi dalam {$seconds} detik.",
                ]);
        }

        $request->validate([
            'email' => ['required', 'string'],
            'whatsapp_number' => ['required', 'string'],
        ], [
            'email.required' => 'Email pendaftaran wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $normalizedWa = Registration::normalizeWhatsapp($rawWa);

        // Pencarian email case-insensitive
        $participant = Registration::whereRaw('LOWER(email) = ?', [$email])->first();

        $isAuthenticated = false;

        if ($participant) {
            // Verifikasi password hashed
            if (!empty($participant->password) && Hash::check($normalizedWa, $participant->password)) {
                $isAuthenticated = true;
            } elseif (Registration::normalizeWhatsapp($participant->whatsapp_number) === $normalizedWa) {
                // Fallback & perbarui hash jika sebelumnya belum ter-hash
                $isAuthenticated = true;
                $participant->password = Hash::make($normalizedWa);
                $participant->save();
            }
        }

        if ($isAuthenticated) {
            RateLimiter::clear($throttleKey);
            Auth::guard('participant')->login($participant, $request->boolean('remember'));
            $request->session()->regenerate();
            session()->forget('url.intended');

            return redirect()->route('participant.dashboard')
                ->with('status', "Selamat datang, {$participant->full_name}!");
        }

        // Catat percobaan gagal
        RateLimiter::hit($throttleKey, 60);

        return redirect()->route('admin.login', ['tab' => 'participant'])
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'participant' => 'Email atau nomor WhatsApp salah.',
            ]);
    }

    /**
     * Logout peserta.
     */
    public function logoutParticipant(Request $request): RedirectResponse
    {
        Auth::guard('participant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login', ['tab' => 'participant'])
            ->with('status', 'Anda telah berhasil keluar dari akun peserta.');
    }

    /**
     * Logout pengguna (admin atau dewan juri).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login', ['tab' => 'admin'])
            ->with('status', 'Anda telah berhasil keluar dari sistem.');
    }
}
