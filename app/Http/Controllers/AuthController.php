<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    /**
     * Mulai alur OAuth (Google / Apple).
     * Jika kredensial belum dikonfigurasi, jatuh ke login demo agar tetap bisa dicoba.
     */
    public function redirect(string $provider)
    {
        $this->ensureValidProvider($provider);

        $configured = config("services.$provider.client_id");
        if (empty($configured)) {
            return $this->demoLogin($provider);
        }

        try {
            return Socialite::driver($provider)->redirect();
        } catch (Throwable) {
            return redirect()->route('login')
                ->with('error', 'Login '.ucfirst($provider).' belum dikonfigurasi. Coba login demo.');
        }
    }

    public function callback(string $provider)
    {
        $this->ensureValidProvider($provider);

        try {
            $social = Socialite::driver($provider)->user();
        } catch (Throwable) {
            return redirect()->route('login')->with('error', 'Gagal login dengan '.ucfirst($provider).'.');
        }

        // Cari user berdasarkan email. Jika belum ada, buat baru dengan data Google.
        // firstOrCreate memastikan name & role user lama tidak tertimpa setiap login.
        $user = User::firstOrCreate(
            ['email' => $social->getEmail()],
            ['name' => $social->getName() ?: ($social->getNickname() ?: 'Pengguna')]
        );

        // Update info OAuth setiap login agar selalu sinkron dengan akun Google.
        $user->update([
            'provider'    => $provider,
            'provider_id' => $social->getId(),
            'avatar'      => $social->getAvatar(),
        ]);

        Auth::login($user, true);

        $dest = $user->isAdmin() ? route('admin.dashboard') : route('home');
        return redirect()->intended($dest)->with('ok', 'Selamat datang, '.(string) $user->name.'!');
    }

    /**
     * Login demo (development) — membuat/mengambil akun pelanggan tanpa OAuth nyata.
     */
    public function demoLogin(string $provider = 'demo')
    {
        if (! config('services.auth_demo.allow')) {
            return redirect()->route('login')->with('error', 'Login demo dinonaktifkan.');
        }

        $email = 'demo_'.Str::lower($provider).'@ruangrasa.test';
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Pelanggan Demo '.ucfirst($provider),
                'provider' => 'demo',
                'role' => 'customer',
            ]
        );

        Auth::login($user, true);

        return redirect()->intended(route('home'))
            ->with('ok', 'Login demo berhasil (mode pengembangan).');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'email.unique'       => 'Email sudah terdaftar, silakan masuk.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('home')->with('ok', 'Akun berhasil dibuat. Selamat datang, '.$data['name'].'!');
    }

    /**
     * Login admin/pelanggan demo via email+password (untuk panel admin & uji).
     */
    public function passwordLogin(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($data, true)) {
            $request->session()->regenerate();
            /** @var User $user */
            $user = Auth::user();
            $dest = $user->isAdmin() ? route('admin.dashboard') : route('home');
            return redirect()->intended($dest)->with('ok', 'Berhasil masuk.');
        }

        return back()->with('error', 'Email atau kata sandi salah.')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('ok', 'Anda telah keluar.');
    }

    protected function ensureValidProvider(string $provider): void
    {
        abort_unless(\in_array($provider, ['google', 'apple'], true), 404);
    }
}
