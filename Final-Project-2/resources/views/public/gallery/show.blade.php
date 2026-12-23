@extends('layouts.public')

@section('title', $gallery->title . ' — ' . ($site?->site_name ?? 'SetupSpace'))

@section('content')
    @php
        $hasImage = $gallery->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($gallery->image);
        $hasAvatar = $gallery->user->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($gallery->user->photo);
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('gallery.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 transition hover:text-sky-600 dark:hover:text-sky-400">
            &larr; Kembali ke Galeri
        </a>

        <div class="mt-6 grid gap-8 lg:grid-cols-5">
            {{-- Foto Utama & Deskripsi --}}
            <div class="flex flex-col gap-6 lg:col-span-3">
                <div class="overflow-hidden rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                    @if ($hasImage)
                        <img src="{{ asset('storage/'.$gallery->image) }}"
                             alt="{{ $gallery->title }}"
                             class="aspect-video w-full object-cover">
                    @else
                        <div class="flex aspect-video w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-slate-100 dark:from-slate-800 via-slate-50 dark:via-slate-900 to-sky-100/70 dark:to-sky-950/60 text-slate-600 dark:text-slate-400">
                            <span class="text-sm font-medium text-slate-500">Gambar belum diunggah ({{ $gallery->image }})</span>
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Deskripsi Setup</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700 dark:text-slate-300">
                        {{ $gallery->description }}
                    </p>
                </div>
            </div>

            {{-- Sidebar Info & Specs --}}
            <aside class="flex flex-col gap-6 lg:col-span-2">
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6">
                    <a href="{{ route('gallery.index', ['kategori' => $gallery->category->slug]) }}"
                       class="inline-block rounded-full bg-sky-100/80 dark:bg-sky-500/15 px-3 py-1 text-xs font-medium text-sky-700 dark:text-sky-300">
                        {{ $gallery->category->name }}
                    </a>

                    <h1 class="mt-3 text-2xl font-bold leading-snug text-slate-900 dark:text-white">{{ $gallery->title }}</h1>

                    <div class="mt-5 flex items-center gap-3 border-t border-slate-200 dark:border-slate-800 pt-5">
                        @if ($hasAvatar)
                            <img src="{{ asset('storage/'.$gallery->user->photo) }}"
                                 alt="{{ $gallery->user->name }}"
                                 class="size-11 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                        @else
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-sky-100 dark:bg-sky-500/20 font-bold text-sky-700 dark:text-sky-300">
                                {{ strtoupper(substr($gallery->user->name, 0, 1)) }}
                            </span>
                        @endif
                        <div>
                            <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $gallery->user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $gallery->user->npm }} &middot; {{ $gallery->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

                @if ($specLines->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6">
                        <h2 class="text-sm font-semibold tracking-wider text-slate-600 dark:text-slate-400 uppercase">Daftar Spesifikasi</h2>
                        <dl class="mt-4 divide-y divide-slate-200 dark:divide-slate-800/80 text-sm">
                            @foreach ($specLines as $spec)
                                <div class="flex flex-col gap-0.5 py-2.5 sm:flex-row sm:justify-between sm:gap-4">
                                    @if ($spec['label'] !== null)
                                        <dt class="shrink-0 text-slate-600 dark:text-slate-400">{{ $spec['label'] }}</dt>
                                        <dd class="font-medium text-slate-900 dark:text-slate-100 sm:text-right">{{ $spec['value'] }}</dd>
                                    @else
                                        <dd class="text-slate-700 dark:text-slate-200">{{ $spec['value'] }}</dd>
                                    @endif
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </aside>
        </div>

        @if ($relatedGalleries->isNotEmpty())
            <div class="mt-16 border-t border-slate-200/80 dark:border-slate-800/80 pt-12">
                <h2 class="mb-6 text-xl font-bold text-slate-900 dark:text-white">Setup Serupa</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedGalleries as $related)
                        <x-gallery-card :gallery="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection