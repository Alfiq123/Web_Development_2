<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('captcha');
        $data['foto'] = $request->file('foto')->store('foto-profil', 'public');

        $user = User::create($data); // password di-hash otomatis lewat casts()

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}