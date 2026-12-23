@extends('layouts.public')

@section('title', $article->title . ' — ' . ($site?->site_name ?? 'SetupSpace'))

@section('content')
    @php
        $hasThumbnail = $article->thumbnail && \Illuminate\Support\Facades\Storage::disk('public')->exists($article->thumbnail);
        $hasAvatar = $article->user->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($article->user->photo);
    @endphp

    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('article.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 transition hover:text-cyan-600 dark:hover:text-cyan-400">
            &larr; Kembali ke Artikel
        </a>

        <header class="mt-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <a href="{{ route('article.index', ['kategori' => $article->category->slug]) }}"
                   class="rounded-full bg-cyan-100/80 dark:bg-cyan-500/15 px-3 py-1 font-medium text-cyan-700 dark:text-cyan-300">
                    {{ $article->category->name }}
                </a>
                <span class="text-slate-500">{{ $article->created_at->format('d M Y') }}</span>
                <span class="text-slate-500">&middot; {{ number_format($article->views) }} kali dibaca</span>
            </div>

            <h1 class="text-3xl font-bold leading-tight tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                {{ $article->title }}
            </h1>

            <div class="flex items-center gap-3 pt-2">
                @if ($hasAvatar)
                    <img src="{{ asset('storage/'.$article->user->photo) }}"
                         alt="{{ $article->user->name }}"
                         class="size-10 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                @else
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-cyan-100 dark:bg-cyan-500/20 font-bold text-cyan-700 dark:text-cyan-300">
                        {{ strtoupper(substr($article->user->name, 0, 1)) }}
                    </span>
                @endif
                <div>
                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $article->user->name }}</div>
                    <div class="text-xs text-slate-500">{{ $article->user->npm }}</div>
                </div>
            </div>
        </header>

        @if ($hasThumbnail)
            <div class="mt-8 overflow-hidden rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                <img src="{{ asset('storage/'.$article->thumbnail) }}"
                     alt="{{ $article->title }}"
                     class="aspect-video w-full object-cover">
            </div>
        @endif

        <div class="mt-8 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-6 sm:p-10">
            <div class="whitespace-pre-line text-base leading-8 text-slate-700 dark:text-slate-200">
                {{ $article->content }}
            </div>
        </div>

        @if ($relatedArticles->isNotEmpty())
            <div class="mt-16 border-t border-slate-200/80 dark:border-slate-800/80 pt-12">
                <h2 class="mb-6 text-xl font-bold text-slate-900 dark:text-white">Baca Juga</h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($relatedArticles as $related)
                        <x-article-card :article="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection