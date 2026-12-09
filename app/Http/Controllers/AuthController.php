<?php


namespace App\Http\Controllers;


use App\Helper\CustomController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends CustomController
{
    /** Batas percobaan login gagal per username + IP sebelum dikunci sementara. */
    private const MAKS_PERCOBAAN = 5;
    private const KUNCI_DETIK = 60;

    public function __construct()
    {
        parent::__construct();
        $this->middleware('guest')->except('logout');
    }

    public function login()
    {
        if ($this->request->method() === 'POST') {
            $username = (string) $this->postField('username');
            $kunci = 'login:' . Str::lower($username) . '|' . request()->ip();

            // Cegah tebak password berulang (brute force)
            if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
                $detik = RateLimiter::availableIn($kunci);
                return redirect('/auth')->with('failed', "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik.");
            }

            $credentials = [
                'username' => $username,
                'password' => $this->postField('password')
            ];

            if ($this->isAuth($credentials)) {
                RateLimiter::clear($kunci);
                request()->session()->regenerate(); // cegah session fixation
                return redirect()->intended('/admin');
            }

            RateLimiter::hit($kunci, self::KUNCI_DETIK);
            return redirect('/auth')->with('failed', 'Periksa Kembali Username dan Password Anda');
        }
        return view('auth.login');
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    }
}
