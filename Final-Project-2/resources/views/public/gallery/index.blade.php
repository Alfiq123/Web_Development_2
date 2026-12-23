@extends('layouts.public')

@section('title', 'Galeri Setup — ' . ($site?->site_name ?? 'SetupSpace'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Galeri Setup</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Kumpulan Desk Setup, Custom Keyboard, PC Build, dan periferal pilihan komunitas.
                </p>
            </div>

            <form action="{{ route('gallery.index') }}" method="GET" class="flex w-full gap-2 md:w-auto">
                @if ($categorySlug !== '')
                    <input type="hidden" name="kategori" value="{{ $categorySlug }}">
                @endif
                <input type="search" name="q" value="{{ $search }}"
                       placeholder="Cari judul atau spesifikasi..."
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition focus:border-sky-500 md:w-72">
                <button type="submit"
                        class="shrink-0 rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
                    Cari
                </button>
            </form>
        </div>

        {{-- Category Chips --}}
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('gallery.index', array_filter(['q' => $search])) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-medium transition {{ $categorySlug === '' ? 'border-sky-500 bg-sky-100/80 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-slate-400 dark:hover:border-slate-600 hover:text-slate-900 dark:hover:text-white' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('gallery.index', array_filter(['q' => $search, 'kategori' => $category->slug])) }}"
                   class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-sm font-medium transition {{ $categorySlug === $category->slug ? 'border-sky-500 bg-sky-100/80 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:border-slate-400 dark:hover:border-slate-600 hover:text-slate-900 dark:hover:text-white' }}">
                    <span>{{ $category->name }}</span>
                    <span class="text-xs opacity-70">{{ $category->galleries_count }}</span>
                </a>
            @endforeach
        </div>

        @if ($search !== '' || $categorySlug !== '')
            <div class="mt-4 flex items-center gap-3 text-xs text-slate-600 dark:text-slate-400">
                <span>Menampilkan {{ $galleries->total() }} hasil</span>
                <a href="{{ route('gallery.index') }}" class="font-medium text-sky-600 dark:text-sky-400 hover:underline">Reset filter</a>
            </div>
        @endif

        @if ($galleries->isEmpty())
            <div class="mt-10 rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/40 p-16 text-center">
                <p class="text-base font-medium text-slate-700 dark:text-slate-300">Tidak ada setup yang ditemukan.</p>
                <p class="mt-1 text-sm text-slate-500">Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <x-gallery-card :gallery="$gallery" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $galleries->links() }}
            </div>
        @endif
    </section>
@endsection