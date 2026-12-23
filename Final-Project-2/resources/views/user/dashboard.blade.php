@extends('layouts.user')

@section('title', 'Dashboard Member — SetupSpace')
@section('header', 'Dashboard Member')

@section('content')
    @php
        $hasAvatar = $user->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->photo);
    @endphp

    <div class="flex flex-col gap-6">
        {{-- Kartu Profil User --}}
        <section class="flex flex-col gap-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                @if ($hasAvatar)
                    <img src="{{ asset('storage/'.$user->photo) }}"
                         alt="{{ $user->name }}"
                         class="size-20 shrink-0 rounded-2xl border border-slate-300 dark:border-slate-700 object-cover">
                @else
                    <span class="flex size-20 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-100 dark:from-sky-500/30 to-cyan-100 dark:to-cyan-500/20 text-2xl font-bold text-sky-700 dark:text-sky-300">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                @endif

                <div class="flex flex-col gap-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $user->name }}</h2>
                        <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-2.5 py-0.5 text-xs font-medium text-sky-700 dark:text-sky-300">{{ $user->npm }}</span>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $user->email }} &middot; {{ $user->phone }}</p>
                    <p class="text-xs text-slate-500">{{ $user->address }} &middot; Bergabung {{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <a href="{{ route('user.profile.edit') }}"
               class="shrink-0 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/60 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 dark:text-slate-200 transition hover:border-sky-500/60 hover:text-sky-700 dark:hover:text-sky-300">
                Edit Profil
            </a>
        </section>

        {{-- Statistik Pribadi --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['galleries']) }}</div>
                <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Total Setup Saya</div>
            </div>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['articles']) }}</div>
                <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Total Artikel Saya</div>
            </div>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($stats['published']) }}</div>
                <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Artikel Terbit</div>
            </div>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                <div class="text-2xl font-bold text-cyan-600 dark:text-cyan-400">{{ number_format($stats['views']) }}</div>
                <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Total Pembaca</div>
            </div>
        </section>

        {{-- Galeri & Artikel Terbaru --}}
        <div class="grid gap-6 xl:grid-cols-2">
            <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h3 class="font-semibold text-slate-900 dark:text-white">Setup Terbaru Saya</h3>
                    <a href="{{ route('user.galleries.index') }}" class="text-xs font-medium text-sky-600 dark:text-sky-400 hover:underline">Kelola semua &rarr;</a>
                </div>

                @if ($recentGalleries->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-200 dark:border-slate-800 p-6 text-center text-sm text-slate-600 dark:text-slate-400">
                        Belum ada setup. <a href="{{ route('user.galleries.create') }}" class="text-sky-600 dark:text-sky-400 hover:underline">Upload sekarang</a>
                    </div>
                @else
                    <div class="divide-y divide-slate-200 dark:divide-slate-800/80">
                        @foreach ($recentGalleries as $gallery)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <a href="{{ route('gallery.show', $gallery) }}" class="block truncate text-sm font-medium text-slate-900 dark:text-slate-100 hover:text-sky-600 dark:hover:text-sky-400">
                                        {{ $gallery->title }}
                                    </a>
                                    <span class="text-xs text-slate-500">{{ $gallery->category->name }} &middot; {{ $gallery->created_at->format('d M Y') }}</span>
                                </div>
                                <a href="{{ route('user.galleries.edit', $gallery) }}" class="shrink-0 text-xs font-medium text-sky-600 dark:text-sky-400 hover:underline">Edit</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h3 class="font-semibold text-slate-900 dark:text-white">Artikel Terbaru Saya</h3>
                    <a href="{{ route('user.articles.index') }}" class="text-xs font-medium text-cyan-600 dark:text-cyan-400 hover:underline">Kelola semua &rarr;</a>
                </div>

                @if ($recentArticles->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-200 dark:border-slate-800 p-6 text-center text-sm text-slate-600 dark:text-slate-400">
                        Belum ada artikel. <a href="{{ route('user.articles.create') }}" class="text-cyan-600 dark:text-cyan-400 hover:underline">Tulis sekarang</a>
                    </div>
                @else
                    <div class="divide-y divide-slate-200 dark:divide-slate-800/80">
                        @foreach ($recentArticles as $article)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="truncate text-sm font-medium text-slate-900 dark:text-slate-100">{{ $article->title }}</span>
                                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-medium {{ $article->status === 'published' ? 'bg-emerald-100/80 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100/80 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                                            {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-slate-500">{{ $article->category->name }} &middot; {{ number_format($article->views) }} dibaca</span>
                                </div>
                                <a href="{{ route('user.articles.edit', $article) }}" class="shrink-0 text-xs font-medium text-cyan-600 dark:text-cyan-400 hover:underline">Edit</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection