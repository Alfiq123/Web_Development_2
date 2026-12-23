@extends('layouts.public')

@section('title', 'Contact Us — ' . ($site?->site_name ?? 'SetupSpace'))

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-5">
            {{-- Info Kontak --}}
            <div class="flex flex-col gap-6 lg:col-span-2">
                <div>
                    <span class="inline-block rounded-full bg-sky-50 dark:bg-sky-500/10 px-3 py-1 text-xs font-medium text-sky-700 dark:text-sky-300">
                        Hubungi Kami
                    </span>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Contact Us</h1>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Punya pertanyaan, saran kategori baru, kendala upload, atau ide kolaborasi komunitas? Kirim pesan langsung kepada tim kami.
                    </p>
                </div>

                <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6 text-sm">
                    <div>
                        <span class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Email</span>
                        <p class="mt-1 text-slate-700 dark:text-slate-200">{{ $siteProfile?->email ?? 'hello@setupspace.local' }}</p>
                    </div>
                    <div class="border-t border-slate-200 dark:border-slate-800 pt-4">
                        <span class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Telepon</span>
                        <p class="mt-1 text-slate-700 dark:text-slate-200">{{ $siteProfile?->phone ?? '0812-0000-1111' }}</p>
                    </div>
                    <div class="border-t border-slate-200 dark:border-slate-800 pt-4">
                        <span class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Alamat</span>
                        <p class="mt-1 text-slate-700 dark:text-slate-200">{{ $siteProfile?->address ?? 'Jl. Teknologi Raya No. 42, Bandung' }}</p>
                    </div>
                </div>
            </div>

            {{-- Form Pesan --}}
            <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 sm:p-8 lg:col-span-3">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-300 dark:border-emerald-500/30 bg-emerald-50 dark:bg-emerald-500/10 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="flex flex-col gap-5" novalidate>
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   placeholder="Nama kamu"
                                   class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                            @error('name')
                                <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="xxx@xxx.xxx"
                                   class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('email') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                            @error('email')
                                <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Subjek</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                               placeholder="Contoh: Saran kategori baru"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('subject') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('subject')
                            <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Pesan</label>
                        <textarea id="message" name="message" rows="5"
                                  placeholder="Tuliskan pesanmu secara lengkap..."
                                  class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('message') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-sky-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/20 transition hover:bg-sky-400 sm:w-fit">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection