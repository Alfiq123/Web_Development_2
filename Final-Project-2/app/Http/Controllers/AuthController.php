<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman Login.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Proses Login & redirect sesuai role.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang kembali, Admin!');
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Berhasil login. Selamat berkarya!');
    }

    /**
     * Tampilkan halaman Register.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Generate gambar Captcha SVG berbasis Session (100% offline).
     */
    public function captchaImage(Request $request): Response
    {
        // Hindari karakter mirip (0/O, 1/I/L)
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code  = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $request->session()->put('captcha_code', $code);

        // Garis acak pengganggu
        $lines = '';
        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(0, 170);
            $y1 = random_int(0, 50);
            $x2 = random_int(0, 170);
            $y2 = random_int(0, 50);
            $lines .= "<line x1='{$x1}' y1='{$y1}' x2='{$x2}' y2='{$y2}' stroke='#38bdf8' stroke-opacity='0.35' stroke-width='1.5'/>";
        }

        // Titik acak pengganggu
        $dots = '';
        for ($i = 0; $i < 25; $i++) {
            $cx = random_int(4, 166);
            $cy = random_int(4, 46);
            $dots .= "<circle cx='{$cx}' cy='{$cy}' r='1.3' fill='#94a3b8' fill-opacity='0.45'/>";
        }

        // Render tiap huruf sedikit miring
        $letters = '';
        for ($i = 0; $i < strlen($code); $i++) {
            $x      = 22 + ($i * 28);
            $y      = random_int(30, 36);
            $rotate = random_int(-18, 18);
            $char   = $code[$i];
            $letters .= "<text x='{$x}' y='{$y}' fill='#f8fafc' font-family='monospace' font-size='25' font-weight='bold' transform='rotate({$rotate} {$x} {$y})'>{$char}</text>";
        }

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="170" height="50" viewBox="0 0 170 50">
            <rect width="170" height="50" rx="8" fill="#0f172a"/>
            {$lines}
            {$dots}
            {$letters}
        </svg>
        SVG;

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Proses Register lengkap (validasi semua syarat To-Do.md + upload foto).
     */
    public function register(Request $request): RedirectResponse
    {
        $sessionCaptcha = (string) $request->session()->pull('captcha_code', '');

        $validated = $request->validate([
            'name'    => ['required', 'string', 'min:3', 'max:100'],
            'npm'     => ['required', 'string', 'max:30', 'unique:users,npm'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'phone'   => ['required', 'regex:/^\d{4}-\d{4}-\d{4}-\d{4}$/'],
            'email'   => [
                'required',
                'string',
                'email',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                'max:150',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'captcha'  => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) use ($sessionCaptcha): void {
                    if ($sessionCaptcha === '' || strtoupper(trim((string) $value)) !== $sessionCaptcha) {
                        $fail('Kode captcha tidak cocok. Silakan coba lagi.');
                    }
                },
            ],
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048', // maksimal 2 MB
                'dimensions:min_width=100,min_height=100',
            ],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'npm.required'       => 'NPM / Member ID wajib diisi.',
            'npm.unique'         => 'NPM / Member ID sudah terdaftar.',
            'address.required'   => 'Alamat wajib diisi.',
            'address.min'        => 'Alamat minimal 5 karakter.',
            'phone.required'     => 'Nomor telepon wajib diisi.',
            'phone.regex'        => 'Format telepon wajib xxxx-xxxx-xxxx-xxxx (16 digit angka).',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.regex'        => 'Format email wajib seperti xxx@xxx.xxx.',
            'email.unique'       => 'Email sudah digunakan oleh akun lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password.',
            'captcha.required'   => 'Kode captcha wajib diisi.',
            'photo.required'     => 'Foto profil wajib diunggah.',
            'photo.image'        => 'File harus berupa gambar yang valid.',
            'photo.mimes'        => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2 MB.',
            'photo.dimensions'   => 'Resolusi foto minimal 100x100 piksel.',
        ]);

        // Simpan foto ke storage/app/public/avatars dengan nama acak aman
        $photoPath = $request->file('photo')->store('avatars', 'public');

        User::create([
            'name'     => $validated['name'],
            'npm'      => $validated['npm'],
            'address'  => $validated['address'],
            'phone'    => $validated['phone'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'photo'    => $photoPath,
            'role'     => 'user', // selalu paksa role 'user' demi keamanan
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login dengan akun baru Anda.');
    }

    /**
     * Proses Logout aman.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}