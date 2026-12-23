@extends('layouts.public')

@section('title', 'Login — ' . ($site?->site_name ?? 'SetupSpace'))

@section('content')
    <section class="mx-auto flex max-w-md flex-col px-4 py-16 sm:px-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/75 p-7 shadow-2xl shadow-slate-200/80 dark:shadow-slate-950/60 sm:p-9">
            <div class="mb-6">
                <span class="inline-block rounded-full bg-sky-50 dark:bg-sky-500/10 px-3 py-1 text-xs font-medium text-sky-700 dark:text-sky-300">
                    Area Member &amp; Admin
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Masuk ke {{ $site?->site_name ?? 'SetupSpace' }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Masuk untuk membagikan Desk Setup dan artikelmu.</p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-300 dark:border-emerald-500/30 bg-emerald-50 dark:bg-emerald-500/10 px-4 py-2.5 text-sm text-emerald-700 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-5 rounded-xl border border-rose-300 dark:border-rose-500/30 bg-rose-50 dark:bg-rose-500/10 px-4 py-2.5 text-sm text-rose-700 dark:text-rose-300">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-4" novalidate>
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@domain.com" autofocus
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('email') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-400 select-none">
                    <input type="checkbox" name="remember"
                           class="size-4 rounded border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-sky-500 focus:ring-sky-500/40">
                    <span>Ingat saya</span>
                </label>

                <button type="submit"
                        class="mt-2 w-full rounded-xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/20 transition hover:bg-sky-400">
                    Login
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-medium text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </section>
@endsection