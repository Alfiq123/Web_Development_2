@extends('layouts.user')

@section('title', 'Galeri Saya — SetupSpace')
@section('header', 'Galeri Saya')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-600 dark:text-slate-400">Kelola semua foto Desk Setup, Custom Keyboard, dan PC Build milikmu.</p>
        <a href="{{ route('user.galleries.create') }}"
           class="rounded-xl bg-sky-500 px-4 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
            + Tambah Setup
        </a>
    </div>

    @if ($galleries->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/40 p-16 text-center">
            <p class="text-base font-medium text-slate-700 dark:text-slate-300">Kamu belum mengunggah setup apa pun.</p>
            <a href="{{ route('user.galleries.create') }}" class="mt-4 inline-block rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-sky-400">
                Upload Setup Pertama
            </a>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($galleries as $gallery)
                @php
                    $hasImage = $gallery->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($gallery->image);
                @endphp
                <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70">
                    <div class="relative aspect-video bg-white dark:bg-slate-900">
                        @if ($hasImage)
                            <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="size-full object-cover">
                        @else
                            <div class="flex size-full items-center justify-center bg-gradient-to-br from-slate-100 dark:from-slate-800 to-sky-100/70 dark:to-sky-950/60 text-xs text-slate-500">
                                Tanpa preview gambar
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 rounded-full bg-slate-950/80 px-2.5 py-0.5 text-xs font-medium text-sky-200 backdrop-blur-sm">
                            {{ $gallery->category->name }}
                        </span>
                    </div>

                    <div class="flex grow flex-col gap-2 p-5">
                        <h3 class="line-clamp-1 font-semibold text-slate-900 dark:text-white">{{ $gallery->title }}</h3>
                        <p class="line-clamp-2 grow text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $gallery->description }}</p>

                        <div class="mt-3 flex items-center gap-2 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs font-medium">
                            <a href="{{ route('gallery.show', $gallery) }}"
                               class="rounded-lg border border-slate-300 dark:border-slate-700 px-3 py-1.5 text-slate-700 dark:text-slate-300 hover:border-slate-400 dark:hover:border-slate-500 hover:text-slate-900 dark:hover:text-white">
                                Lihat
                            </a>
                            <a href="{{ route('user.galleries.edit', $gallery) }}"
                               class="rounded-lg bg-sky-100/80 dark:bg-sky-500/15 px-3 py-1.5 text-sky-700 dark:text-sky-300 hover:bg-sky-200/80 dark:hover:bg-sky-500/25">
                                Edit
                            </a>
                            <form action="{{ route('user.galleries.destroy', $gallery) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus setup ini?')" class="ml-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-lg bg-rose-50 dark:bg-rose-500/10 px-3 py-1.5 text-rose-600 dark:text-rose-400 hover:bg-rose-200/80 dark:hover:bg-rose-500/20">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $galleries->links() }}
        </div>
    @endif
@endsection