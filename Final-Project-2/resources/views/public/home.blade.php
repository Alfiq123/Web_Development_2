@extends('layouts.public')

@section('title', ($siteProfile?->site_name ?? 'SetupSpace') . ' — Showcase Desk Setup, Custom Keyboard & PC Build')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-slate-200/80 dark:border-slate-800/80">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(14,165,233,0.16),_transparent_55%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 md:py-28 lg:px-8">
            <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-sky-200 dark:border-sky-500/30 bg-sky-50 dark:bg-sky-500/10 px-3.5 py-1 text-xs font-medium text-sky-700 dark:text-sky-300">
                    <span class="size-1.5 rounded-full bg-sky-400"></span>
                    Komunitas Desk Setup &amp; Hardware Enthusiast
                </span>

                <h1 class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-5xl lg:text-6xl">
                    Temukan &amp; Pamerkan
                    <span class="bg-gradient-to-r from-sky-600 dark:from-sky-400 to-cyan-600 dark:to-cyan-300 bg-clip-text text-transparent">Setup Impianmu</span>
                </h1>

                <p class="max-w-2xl text-base leading-relaxed text-slate-600 dark:text-slate-400 sm:text-lg">
                    {{ $siteProfile?->tagline ?? 'Ruang inspirasi Desk Setup, Custom Keyboard, dan PC Build beserta daftar spesifikasi lengkap dan panduan dari komunitas.' }}
                </p>

                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    <a href="{{ route('gallery.index') }}"
                       class="rounded-xl bg-sky-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/20 transition hover:bg-sky-400">
                        Jelajahi Galeri
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                           class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-6 py-3 text-sm font-semibold text-slate-900 dark:text-slate-100 transition hover:border-slate-400 dark:hover:border-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Gabung Gratis
                        </a>
                    @else
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                           class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-6 py-3 text-sm font-semibold text-slate-900 dark:text-slate-100 transition hover:border-slate-400 dark:hover:border-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Buka Dashboard
                        </a>
                    @endguest
                </div>
            </div>

            {{-- Stats Bar --}}
            <div class="mx-auto mt-14 grid max-w-4xl grid-cols-2 gap-4 md:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 text-center">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">{{ number_format($stats['galleries']) }}</div>
                    <div class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">Setup Dipamerkan</div>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 text-center">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">{{ number_format($stats['articles']) }}</div>
                    <div class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">Artikel &amp; Panduan</div>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 text-center">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">{{ number_format($stats['members']) }}</div>
                    <div class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">Member Aktif</div>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 text-center">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">{{ number_format($stats['categories']) }}</div>
                    <div class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">Kategori</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori Cepat --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Jelajahi Berdasarkan Kategori</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($categories as $category)
                    <a href="{{ route('gallery.index', ['kategori' => $category->slug]) }}"
                       class="inline-flex items-center gap-2 rounded-full border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-1.5 text-sm text-slate-700 dark:text-slate-300 transition hover:border-sky-500/50 hover:text-sky-700 dark:hover:text-sky-300">
                        <span>{{ $category->name }}</span>
                        <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-xs text-slate-600 dark:text-slate-400">{{ $category->galleries_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Galleries --}}
    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Setup Terbaru</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Inspirasi meja kerja, custom keyboard, dan rakitan PC terbaru dari member.</p>
            </div>
            <a href="{{ route('gallery.index') }}" class="shrink-0 text-sm font-medium text-sky-600 dark:text-sky-400 transition hover:text-sky-700 dark:hover:text-sky-300">
                Lihat semua &rarr;
            </a>
        </div>

        @if ($featuredGalleries->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/40 p-12 text-center text-sm text-slate-600 dark:text-slate-400">
                Belum ada galeri yang diunggah.
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredGalleries as $gallery)
                    <x-gallery-card :gallery="$gallery" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Latest Articles --}}
    <section class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Artikel &amp; Panduan Terbaru</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Tips cable management, pemilihan switch, hingga kesalahan umum merakit PC.</p>
            </div>
            <a href="{{ route('article.index') }}" class="shrink-0 text-sm font-medium text-cyan-600 dark:text-cyan-400 transition hover:text-cyan-700 dark:hover:text-cyan-300">
                Lihat semua &rarr;
            </a>
        </div>

        @if ($latestArticles->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/40 p-12 text-center text-sm text-slate-600 dark:text-slate-400">
                Belum ada artikel yang dipublikasikan.
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($latestArticles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- CTA Section --}}
    <section class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center justify-between gap-6 rounded-3xl border border-sky-200 dark:border-sky-500/20 bg-gradient-to-r from-sky-50 via-white to-cyan-50/70 dark:from-slate-900 dark:via-sky-950/50 dark:to-slate-900 p-8 text-center md:flex-row md:p-12 md:text-left">
            <div class="max-w-xl">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Punya setup meja kerja yang ingin dibagikan?</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                    Daftar gratis untuk mengunggah galeri setup lengkap dengan daftar spesifikasinya, serta menulis artikel ulasan periferal favoritmu.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-3">
                <a href="{{ route('register') }}"
                   class="rounded-xl bg-sky-500 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
                    Daftar Sekarang
                </a>
                <a href="{{ route('contact') }}"
                   class="rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-900/80 px-6 py-3 text-sm font-semibold text-slate-700 dark:text-slate-200 transition hover:border-slate-400 dark:hover:border-slate-500">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>
@endsection