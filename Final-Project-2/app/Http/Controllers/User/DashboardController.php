<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'galleries' => $user->galleries()->count(),
            'articles' => $user->articles()->count(),
            'published' => $user->articles()->where('status', 'published')->count(),
            'views' => (int) $user->articles()->sum('views'),
        ];

        $recentGalleries = $user->galleries()
            ->with('category:id,name,slug')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $recentArticles = $user->articles()
            ->with('category:id,name,slug')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('user.dashboard', compact('user', 'stats', 'recentGalleries', 'recentArticles'));
    }

    public function editProfile(Request $request): View
    {
        return view('user.profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'npm' => ['required', 'string', 'max:30', Rule::unique('users', 'npm')->ignore($user->id)],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'phone' => ['required', 'regex:/^\d{4}-\d{4}-\d{4}$/'],
            'email' => [
                'required',
                'string',
                'email',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'npm.required' => 'NPM / Member ID wajib diisi.',
            'npm.unique' => 'NPM / Member ID sudah dipakai akun lain.',
            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal 5 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format telepon wajib xxxx-xxxx-xxxx (12 digit angka).',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Format email wajib seperti xxx@xxx.xxx.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'photo.image' => 'File harus berupa gambar yang valid.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.dimensions' => 'Resolusi foto minimal 100x100 piksel.',
        ]);

        $data = [
            'name' => $validated['name'],
            'npm' => $validated['npm'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
        ];

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $data['photo'] = $request->file('photo')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('user.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('user.profile.edit')
            ->with('success', 'Password berhasil diganti.');
    }
}
